<?php

namespace Modules\Treasury\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Modules\Integrationhub\Services\MercadoPagoCredentials;
use Modules\Treasury\Entities\TreasuryAuditLog;
use Modules\Treasury\Exceptions\TreasuryOperationException;
use Modules\Treasury\Services\TreasuryAuditService;
use Modules\Treasury\Services\TreasurySettingsService;

/**
 * Puesta en marcha de Tesorería: activar o desactivar el módulo y fijar la
 * fecha desde la que cuenta. Es una operación crítica: pide la contraseña del
 * usuario y queda auditada.
 */
class TreasuryConfigurationController extends Controller
{
    use ValidatesTreasuryRequests;

    public function __construct(private TreasurySettingsService $settings)
    {
    }

    public function index()
    {
        $this->authorizePermission('treasury_configuracion');

        $history = TreasuryAuditLog::query()
            ->where('entity', 'treasury_settings')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(fn (TreasuryAuditLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'old' => $log->old_values,
                'new' => $log->new_values,
                'meta' => $log->meta,
                'user' => $log->user?->name,
                'created_at' => $log->created_at?->toDateTimeString(),
            ]);

        return Inertia::render('Treasury::Configuration/Index', [
            'settings' => $this->settings->summary(),
            'history' => $history,
            'canManage' => auth()->user()?->hasPermissionTo('treasury_configuracion'),
            'mercadopago' => app(MercadoPagoCredentials::class)->summary(),
        ]);
    }

    /**
     * Guarda las credenciales de MercadoPago en la integración de IntegrationHub.
     *
     * Los secretos nunca se devuelven completos ni se guardan en la auditoría:
     * solo se anota qué campos se cargaron o se borraron. Un campo vacío
     * conserva el valor que ya estaba guardado.
     */
    public function updateMercadoPago(
        Request $request,
        MercadoPagoCredentials $credentials,
        TreasuryAuditService $audit,
    ) {
        $this->authorizePermission('treasury_configuracion');

        $data = $request->validate([
            'public_key' => ['nullable', 'string', 'max:500'],
            'access_token' => ['nullable', 'string', 'max:1500'],
            'webhook_secret' => ['nullable', 'string', 'max:1500'],
            'test_public_key' => ['nullable', 'string', 'max:500'],
            'test_access_token' => ['nullable', 'string', 'max:1500'],
            'clear' => ['nullable', 'array'],
            'clear.*' => ['string', 'in:public_key,access_token,webhook_secret,test_public_key,test_access_token'],
        ]);

        $clear = $data['clear'] ?? [];
        unset($data['clear']);

        $before = collect($credentials->summary()['fields'])->map(fn ($field) => (bool) $field['configured'])->all();
        $changed = $credentials->save($data, $clear);

        if ($changed === []) {
            return back()->with('error', 'No se cambió ninguna credencial de MercadoPago.');
        }

        $afterSummary = $credentials->summary();
        $after = collect($afterSummary['fields'])->map(fn ($field) => (bool) $field['configured'])->all();

        $audit->log(
            'mercadopago_credentials',
            $afterSummary['integration_id'] ?? null,
            'updated',
            ['configured' => $before],
            ['configured' => $after],
            [
                'critical' => true,
                'note' => 'Credenciales de MercadoPago actualizadas desde Tesorería → Configuración',
                'fields' => $changed,
                'cleared' => $clear,
            ]
        );

        return back()->with('success', 'Credenciales de MercadoPago guardadas y auditadas.');
    }

    /**
     * Guarda la URL de otro sistema que recibe el reenvío del webhook de
     * MercadoPago. Solo se permite si las credenciales y la clave secreta
     * están completas: sin ellas el reenvío no puede funcionar.
     */
    public function updateMercadoPagoForward(
        Request $request,
        MercadoPagoCredentials $credentials,
        TreasuryAuditService $audit,
    ) {
        $this->authorizePermission('treasury_configuracion');

        $data = $request->validate([
            'webhook_url' => ['required', 'string', 'max:1500', 'url:http,https'],
        ]);

        if (! $credentials->canCharge() || ! $credentials->webhookConfigured()) {
            return back()->with('error', 'Completa primero Public Key, Access Token y la clave secreta del webhook.');
        }

        $before = $credentials->forwardWebhookUrl();
        $changed = $credentials->save(['forward_webhook_url' => $data['webhook_url']]);

        if ($changed === []) {
            return back()->with('error', 'No se cambió la URL del webhook de destino.');
        }

        $audit->log(
            'mercadopago_forward_webhook',
            $credentials->summary()['integration_id'] ?? null,
            'updated',
            ['webhook_url' => $before],
            ['webhook_url' => $credentials->forwardWebhookUrl()],
            [
                'critical' => true,
                'note' => 'URL de reenvío del webhook de MercadoPago actualizada desde Tesorería → Configuración',
            ]
        );

        return back()->with('success', 'URL del webhook de destino guardada.');
    }

    /**
     * Guarda la configuración. Crítico: contraseña del usuario y auditoría.
     */
    public function update(Request $request)
    {
        $this->authorizePermission('treasury_configuracion');

        $data = $request->validate([
            'password' => ['required', 'string'],
            'enabled' => ['required', 'boolean'],
            'starts_on' => ['nullable', 'date'],
        ]);

        $user = $request->user();

        if (! $user || ! filled($user->password) || ! Hash::check($data['password'], $user->password)) {
            return back()->with('error', 'Contraseña incorrecta: no se modificó la configuración de Tesorería.');
        }

        try {
            $this->settings->update(
                (bool) $data['enabled'],
                $data['starts_on'] ?? null,
                $user->id,
            );
        } catch (TreasuryOperationException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Configuración de Tesorería guardada y auditada.');
    }
}
