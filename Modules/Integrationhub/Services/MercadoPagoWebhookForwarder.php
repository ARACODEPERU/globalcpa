<?php

namespace Modules\Integrationhub\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Commercial\Entities\CommercialNegotiation;
use Modules\Integrationhub\Entities\MercadoPagoPayment;
use Modules\Onlineshop\Entities\OnliSale;

/**
 * Reenvía la notificación recibida del webhook de MercadoPago a la URL
 * configurada en Tesorería → Configuración.
 *
 * Solo envía cuando están completos todos los datos necesarios: Public Key,
 * Access Token, clave secreta del webhook y la URL de destino. Si falla el
 * envío, se anota en el log y no se rompe la respuesta que espera MercadoPago.
 */
class MercadoPagoWebhookForwarder
{
    public const FIELD = 'forward_webhook_url';

    public function forward(Request $request, MercadoPagoPayment $payment, ?int $eventId = null): bool
    {
        $credentials = app(MercadoPagoCredentials::class);

        if (! $credentials->forwardWebhookReady()) {
            return false;
        }

        $url = $credentials->forwardWebhookUrl();
        $courses = $this->courses($payment);
        $person = $this->person($payment);

        $payload = [
            'evento_id' => $eventId,
            'webhook' => $request->all() + ['query' => $request->query->all()],
            'pago' => [
                'id' => $payment->provider_payment_id,
                'estado' => $payment->status,
                'detalle_estado' => $payment->status_detail,
                'monto_bruto' => $payment->gross_amount !== null ? (float) $payment->gross_amount : null,
                'comision' => (float) $payment->mp_fee,
                'igv_comision' => (float) $payment->mp_fee_igv,
                'neto_recibido' => $payment->net_received_amount !== null ? (float) $payment->net_received_amount : null,
                'moneda' => $payment->currency,
                'metodo_pago' => $payment->payment_method_id,
                'fecha_pago' => $payment->payment_date?->toIso8601String(),
                'origen' => $payment->origin_type,
                'origen_id' => $payment->origin_id,
            ],
            'persona' => $person,
            'cursos' => $courses,
            'nombres_cursos' => array_values(array_map(fn ($course) => $course['nombre'], $courses)),
            'nombre_persona' => $person['nombre'],
        ];

        try {
            $response = Http::timeout(8)
                ->acceptJson()
                ->asJson()
                ->withHeaders([
                    'X-Webhook-Event' => (string) ($eventId ?? ''),
                    'User-Agent' => 'GlobalCPA-Webhook-Forwarder',
                ])
                ->post($url, $payload);

            if (! $response->successful()) {
                Log::warning('[IntegrationHub] El webhook de destino de MercadoPago respondió con error.', [
                    'payment_id' => $payment->provider_payment_id,
                    'status' => $response->status(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('[IntegrationHub] No se pudo reenviar el webhook de MercadoPago.', [
                'payment_id' => $payment->provider_payment_id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Persona que se registró para el pago.
     *
     * @return array{nombre: ?string, email: ?string, documento: ?string, telefono: ?string}
     */
    private function person(MercadoPagoPayment $payment): array
    {
        $person = [
            'nombre' => null,
            'email' => $payment->payer_email,
            'documento' => null,
            'telefono' => null,
        ];

        try {
            if ($payment->origin_type === 'onli_sale' && $payment->origin_id) {
                $sale = OnliSale::find($payment->origin_id);
                $client = $sale?->person;

                $person = [
                    'nombre' => $this->text($sale?->clie_full_name) ?? $this->text($client?->full_name),
                    'email' => $this->text($sale?->email) ?? $this->text($client?->email) ?? $payment->payer_email,
                    'documento' => $this->text($client?->number),
                    'telefono' => $this->text($sale?->phone) ?? $this->text($client?->telephone),
                ];
            } elseif ($payment->origin_type === 'negotiation' && $payment->origin_id) {
                $negotiation = CommercialNegotiation::find($payment->origin_id);
                $data = is_array($negotiation?->client_data ?? null) ? $negotiation->client_data : [];
                $client = $negotiation?->client;

                $person = [
                    'nombre' => $this->text($data['full_name'] ?? null) ?? $this->text($client?->full_name),
                    'email' => $this->text($data['email'] ?? null) ?? $this->text($client?->email) ?? $payment->payer_email,
                    'documento' => $this->text($data['number'] ?? null) ?? $this->text($client?->number),
                    'telefono' => $this->text($data['telephone'] ?? null) ?? $this->text($client?->telephone),
                ];
            }
        } catch (\Throwable $e) {
            // Sin origen legible se envía al menos el correo del pagador.
        }

        return $person;
    }

    /**
     * Cursos pagados con su id y nombre.
     *
     * @return array<int, array{id: int, nombre: string}>
     */
    private function courses(MercadoPagoPayment $payment): array
    {
        return collect($payment->items ?: [])
            ->filter(fn ($item) => is_array($item) && ! empty($item['course_id']))
            ->map(fn ($item) => [
                'id' => (int) $item['course_id'],
                'nombre' => trim((string) ($item['name'] ?? '')),
            ])
            ->unique('id')
            ->values()
            ->all();
    }

    private function text(mixed $value): ?string
    {
        $text = trim((string) ($value ?? ''));

        return $text !== '' ? $text : null;
    }
}
