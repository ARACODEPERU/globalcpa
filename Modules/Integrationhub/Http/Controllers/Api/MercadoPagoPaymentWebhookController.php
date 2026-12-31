<?php

namespace Modules\Integrationhub\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Academic\Services\MercadoPagoWebhookHistory;
use Modules\Academic\Services\MercadoPagoWebhookSignature;
use Modules\Integrationhub\Entities\MercadoPagoWebhookEvent;
use Modules\Integrationhub\Services\MercadoPagoCredentials;
use Modules\Integrationhub\Services\MercadoPagoPaymentGateway;
use Modules\Integrationhub\Services\MercadoPagoPaymentService;
use Modules\Integrationhub\Services\MercadoPagoWebhookForwarder;

/**
 * Webhook de pagos de MercadoPago (negociaciones y carrito de compras).
 *
 * Es público a propósito (MercadoPago no envía sesión) y se valida con la firma
 * `x-signature` y la clave secreta administrada en Tesorería → Configuración.
 * Solo se procesan notificaciones de tipo payment: se consulta el pago real a
 * MercadoPago y se entrega al servicio de pagos, que guarda monto, comisión,
 * IGV, cursos y registra el efecto en Tesorería.
 *
 * Responde 2xx cuando la notificación ya no necesita reintentos y 500 si falló
 * (MercadoPago reintenta).
 */
class MercadoPagoPaymentWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $inicio = microtime(true);

        $respuesta = $this->procesar($request);

        // Cada llegada queda en el Historial de la integración MercadoPago,
        // incluso la prueba del panel o una firma inválida.
        app(MercadoPagoWebhookHistory::class)->record($request, $respuesta, $inicio);

        return $respuesta;
    }

    private function procesar(Request $request): JsonResponse
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'webhook' => 'MercadoPago · pagos',
                'active' => true,
                'message' => 'Punto de recepción activo. MercadoPago envía las notificaciones por POST firmado.',
            ]);
        }

        $secret = app(MercadoPagoCredentials::class)->webhookSecret();

        if ($secret === null || trim($secret) === '') {
            Log::warning('[IntegrationHub] Webhook de pagos de MercadoPago sin secreto configurado.');

            return response()->json(['message' => 'Webhook sin configurar.'], 503);
        }

        // Botón "Simular notificación" del panel de MercadoPago: llega sin firma
        // y con el identificador ficticio 123456. Se responde 200 para que la
        // prueba de la URL pase, pero no se consulta ni se registra nada.
        if ($this->esSimulacionDeMercadoPago($request)) {
            Log::info('[IntegrationHub] Notificación de prueba de MercadoPago recibida (sin firma, no se procesa).');

            return response()->json([
                'received' => true,
                'simulation' => true,
                'message' => 'Prueba de MercadoPago recibida: el webhook está activo.',
            ]);
        }

        $firma = app(MercadoPagoWebhookSignature::class)->validate($request, $secret);

        if (! $firma['valid']) {
            Log::warning('[IntegrationHub] Notificación de pago con firma inválida.', ['motivo' => $firma['reason']]);

            return response()->json(['message' => 'Firma inválida.', 'reason' => $firma['reason']], 401);
        }

        $topic = (string) ($request->input('type') ?? $request->query('topic') ?? $request->query('type') ?? '');
        $action = $request->input('action');
        $dataId = $firma['data_id'];

        $evento = MercadoPagoWebhookEvent::create([
            'topic' => mb_substr($topic !== '' ? $topic : 'desconocido', 0, 40),
            'action' => $action ? mb_substr((string) $action, 0, 40) : null,
            'data_id' => mb_substr($dataId, 0, 64),
            'payload' => $request->all() + ['query' => $request->query->all()],
        ]);

        if (! in_array($topic, ['payment', 'payments'], true)) {
            $evento->forceFill(['processed_at' => now()])->save();

            return response()->json(['received' => true, 'ignored' => true]);
        }

        if (! ctype_digit($dataId)) {
            $evento->forceFill(['processed_at' => now(), 'error' => 'data.id no numérico'])->save();

            return response()->json(['received' => true, 'ignored' => true]);
        }

        try {
            $payload = app(MercadoPagoPaymentGateway::class)->find($dataId);
            $payment = app(MercadoPagoPaymentService::class)->registerGatewayPayment($payload, null, true);

            // Reenvío a otro sistema con los datos recibidos más la persona
            // y los cursos. Solo ocurre si Tesorería tiene todo configurado.
            app(MercadoPagoWebhookForwarder::class)->forward($request, $payment, (int) $evento->id);

            $evento->forceFill(['processed_at' => now()])->save();

            return response()->json([
                'received' => true,
                'payment_id' => $payment->provider_payment_id,
                'status' => $payment->status,
            ]);
        } catch (\Throwable $e) {
            report($e);

            $evento->forceFill(['error' => mb_substr($e->getMessage(), 0, 1000)])->save();

            return response()->json(['message' => 'No se pudo procesar la notificación.'], 500);
        }
    }

    /**
     * Detecta el payload fijo del botón "Simular notificación" del panel de
     * MercadoPago (data.id = 123456, type = payment, sin firma).
     */
    private function esSimulacionDeMercadoPago(Request $request): bool
    {
        $tipo = (string) ($request->input('type') ?? $request->query('type') ?? '');
        $dataId = (string) (
            data_get($request->all(), 'data.id')
            ?? $request->query('data.id')
            ?? $request->query('data_id')
            ?? ''
        );

        return $dataId === '123456' && in_array($tipo, ['payment', 'payments'], true);
    }
}
