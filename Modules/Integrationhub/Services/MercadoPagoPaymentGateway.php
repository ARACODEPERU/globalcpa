<?php

namespace Modules\Integrationhub\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Consulta a MercadoPago el detalle real de un pago por su ID.
 *
 * El webhook solo trae el identificador; el monto, la comisión, el IGV y el
 * estado se leen de la API de MercadoPago con el Access Token configurado.
 */
class MercadoPagoPaymentGateway
{
    private const API_BASE = 'https://api.mercadopago.com';

    /**
     * @return array<string, mixed>
     */
    public function find(string $paymentId): array
    {
        $token = app(MercadoPagoCredentials::class)->accessToken();

        if (! filled($token)) {
            throw new RuntimeException('MercadoPago no tiene Access Token configurado.');
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(20)
            ->get(self::API_BASE . '/v1/payments/' . rawurlencode($paymentId));

        if (! $response->successful()) {
            throw new RuntimeException(
                'MercadoPago respondió HTTP ' . $response->status() . ' al consultar el pago #' . $paymentId . '.'
            );
        }

        $data = $response->json();

        if (! is_array($data) || empty($data['id'])) {
            throw new RuntimeException('MercadoPago no devolvió el detalle del pago #' . $paymentId . '.');
        }

        return $data;
    }
}
