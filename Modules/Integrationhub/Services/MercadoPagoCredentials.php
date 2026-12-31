<?php

namespace Modules\Integrationhub\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Modules\Integrationhub\Entities\Integration;

/**
 * Credenciales de MercadoPago administradas desde Tesorería → Configuración.
 *
 * Los valores se guardan en los campos de autenticación de la integración
 * MercadoPago de IntegrationHub y el .env queda como respaldo. Así el cobro
 * de negociaciones, del carrito y el webhook usan la misma fuente.
 */
class MercadoPagoCredentials
{
    public const INTEGRATION = 'MercadoPago';

    /**
     * Campos administrados: etiqueta, clave del respaldo en config/services.php
     * y tipo con que se registra en integration_auth.
     *
     * @var array<string, array{label: string, fallback: string, type: string, required: bool}>
     */
    public const FIELDS = [
        'public_key' => ['label' => 'Public Key', 'fallback' => 'key', 'type' => 'text', 'required' => true],
        'access_token' => ['label' => 'Access Token de producción', 'fallback' => 'token', 'type' => 'password', 'required' => true],
        'webhook_secret' => ['label' => 'Clave secreta del webhook', 'fallback' => 'webhook_secret', 'type' => 'password', 'required' => true],
        'test_public_key' => ['label' => 'Public Key de prueba', 'fallback' => 'test_public_key', 'type' => 'text', 'required' => false],
        'test_access_token' => ['label' => 'Access Token de prueba', 'fallback' => 'test_token', 'type' => 'password', 'required' => false],
        'forward_webhook_url' => ['label' => 'URL del webhook de destino', 'fallback' => 'forward_webhook', 'type' => 'text', 'required' => false],
    ];

    public function __construct(private IntegrationCredentialResolver $resolver)
    {
    }

    /**
     * Valor vigente del campo (IntegrationHub primero, .env como respaldo).
     */
    public function value(string $field, bool $useEnv = true): ?string
    {
        $info = self::FIELDS[$field] ?? null;

        $fallback = null;
        if ($useEnv && $info) {
            $configured = config('services.mercadopago.' . $info['fallback']);
            $fallback = is_string($configured) && trim($configured) !== '' ? trim($configured) : null;
        }

        $value = $this->resolver->value(self::INTEGRATION, $field, $fallback);

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    public function publicKey(): ?string
    {
        return $this->value('public_key');
    }

    public function accessToken(): ?string
    {
        return $this->value('access_token');
    }

    public function webhookSecret(): ?string
    {
        return $this->value('webhook_secret');
    }

    public function testPublicKey(): ?string
    {
        return $this->value('test_public_key');
    }

    public function testAccessToken(): ?string
    {
        return $this->value('test_access_token');
    }

    /**
     * Hay llaves suficientes para generar el token de tarjeta y cobrar.
     */
    public function canCharge(): bool
    {
        return filled($this->accessToken()) && filled($this->publicKey());
    }

    public function webhookConfigured(): bool
    {
        return filled($this->webhookSecret());
    }

    /**
     * URL de otro sistema que recibe el reenvío del webhook de pagos.
     */
    public function forwardWebhookUrl(): ?string
    {
        return $this->value('forward_webhook_url');
    }

    /**
     * El reenvío solo funciona con todos los datos necesarios completos.
     */
    public function forwardWebhookReady(): bool
    {
        return $this->canCharge() && $this->webhookConfigured() && filled($this->forwardWebhookUrl());
    }

    /**
     * URL pública que se pega en el panel de Webhooks de MercadoPago.
     */
    public function webhookUrl(): string
    {
        return route('integrationhub_mercadopago_webhook');
    }

    public function panelUrl(): string
    {
        return 'https://www.mercadopago.com.pe/developers/panel/app';
    }

    /**
     * Resumen para la pantalla de configuración: nunca devuelve los secretos
     * completos, solo si están configurados, su origen y una versión enmascarada.
     *
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $fields = [];

        foreach (self::FIELDS as $field => $info) {
            $hub = $this->hubValue($field);
            $envRaw = config('services.mercadopago.' . $info['fallback']);
            $env = is_string($envRaw) ? trim($envRaw) : '';
            $value = $hub ?? ($env !== '' ? $env : null);

            $fields[$field] = [
                'label' => $info['label'],
                'configured' => $value !== null,
                'source' => $hub !== null ? 'integrationhub' : ($env !== '' ? 'env' : null),
                'masked' => $this->mask($value),
                'required' => $info['required'],
            ];
        }

        $integration = $this->integration();

        return [
            'integration_id' => $integration?->id,
            'integration_name' => $integration?->name ?? self::INTEGRATION,
            'integration_edit_url' => $integration
                ? route('integrationhub_editar', $integration->id)
                : route('integrationhub_listado'),
            'fields' => $fields,
            'can_charge' => $this->canCharge(),
            'webhook_configured' => $this->webhookConfigured(),
            'webhook_url' => $this->webhookUrl(),
            'panel_url' => $this->panelUrl(),
            'forward' => [
                'base_ready' => $this->canCharge() && $this->webhookConfigured(),
                'configured' => filled($this->forwardWebhookUrl()),
                'active' => $this->forwardWebhookReady(),
                'url' => $this->forwardWebhookUrl(),
            ],
        ];
    }

    /**
     * Guarda los campos con valor y borra los indicados en $clear.
     * Un campo vacío no borra el valor guardado: se conserva.
     *
     * @param  array<string, mixed>  $values
     * @param  array<int, string>  $clear
     * @return array<int, string>  campos modificados
     */
    public function save(array $values, array $clear = []): array
    {
        $integration = $this->ensureIntegration();
        $changed = [];

        foreach (self::FIELDS as $field => $info) {
            if (in_array($field, $clear, true)) {
                $this->upsertField($integration, $field, $info, null);
                $changed[] = $field;
                continue;
            }

            if (! array_key_exists($field, $values)) {
                continue;
            }

            $value = trim((string) $values[$field]);

            if ($value === '') {
                continue;
            }

            $this->upsertField($integration, $field, $info, $value);
            $changed[] = $field;
        }

        return array_values(array_unique($changed));
    }

    /**
     * Valor guardado en IntegrationHub (sin respaldo del .env).
     */
    private function hubValue(string $field): ?string
    {
        try {
            if (! Schema::hasTable('integrations') || ! Schema::hasTable('integration_auth')) {
                return null;
            }

            $integration = $this->integration();

            if (! $integration) {
                return null;
            }

            $auth = $integration->auths()
                ->whereRaw('LOWER(field_name) = ?', [mb_strtolower($field)])
                ->where('is_enabled', true)
                ->first();

            $value = trim((string) ($auth?->field_value ?? ''));

            return $value !== '' ? $value : null;
        } catch (\Throwable $e) {
            Log::warning('[IntegrationHub] No se pudo leer una credencial de MercadoPago.', [
                'field' => $field,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function integration(): ?Integration
    {
        try {
            if (! Schema::hasTable('integrations')) {
                return null;
            }

            return Integration::query()
                ->whereRaw('LOWER(name) = ?', ['mercadopago'])
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function ensureIntegration(): Integration
    {
        $integration = $this->integration();

        if ($integration) {
            return $integration;
        }

        return Integration::create([
            'name' => self::INTEGRATION,
            'url_base' => 'https://api.mercadopago.com',
            'description' => 'Credenciales de la cuenta de MercadoPago usadas por cobros online y suscripciones.',
            'execution_type' => 'manual',
            'is_active' => true,
            'config' => ['timeout' => 30],
        ]);
    }

    /**
     * @param  array{label: string, fallback: string, type: string, required: bool}  $info
     */
    private function upsertField(Integration $integration, string $field, array $info, ?string $value): void
    {
        $auth = $integration->auths()
            ->whereRaw('LOWER(field_name) = ?', [mb_strtolower($field)])
            ->first();

        if ($auth) {
            $auth->update([
                'field_value' => $value,
                'field_type' => $info['type'],
                'is_enabled' => true,
            ]);

            return;
        }

        $integration->auths()->create([
            'field_name' => $field,
            'field_value' => $value,
            'field_type' => $info['type'],
            'auth_location' => 'header',
            'is_enabled' => true,
            'sort_order' => $integration->auths()->count() + 1,
        ]);
    }

    private function mask(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $tail = mb_strlen($value) > 4 ? mb_substr($value, -4) : '';

        return '••••••••' . $tail;
    }
}
