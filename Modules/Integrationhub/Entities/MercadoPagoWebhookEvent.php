<?php

namespace Modules\Integrationhub\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * Notificación recibida del webhook de pagos de MercadoPago.
 *
 * Usa la misma tabla `mercadopago_events` que las suscripciones, separada por
 * `topic` (payment vs subscription_authorized_payment), para auditar qué llegó
 * y poder reprocesar una notificación fallida.
 */
class MercadoPagoWebhookEvent extends Model
{
    protected $table = 'mercadopago_events';

    protected $fillable = [
        'topic',
        'action',
        'data_id',
        'payload',
        'processed_at',
        'error',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
