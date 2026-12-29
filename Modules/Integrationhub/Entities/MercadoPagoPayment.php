<?php

namespace Modules\Integrationhub\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * Pago cobrado con MercadoPago con su comisión, IGV, neto y cursos pagados.
 */
class MercadoPagoPayment extends Model
{
    protected $table = 'mercadopago_payments';

    protected $fillable = [
        'provider_payment_id',
        'external_reference',
        'idempotency_key',
        'origin_type',
        'origin_id',
        'status',
        'status_detail',
        'payment_method_id',
        'payment_type_id',
        'currency',
        'installments',
        'gross_amount',
        'mp_fee',
        'mp_fee_igv',
        'net_received_amount',
        'payer_email',
        'items',
        'description',
        'payload',
        'payment_date',
        'notified_at',
        'treasury_processed_at',
        'treasury_reversed_at',
        'treasury_status',
        'treasury_error',
        'last_synced_at',
    ];

    protected $casts = [
        'items' => 'array',
        'payload' => 'array',
        'gross_amount' => 'decimal:2',
        'mp_fee' => 'decimal:2',
        'mp_fee_igv' => 'decimal:2',
        'net_received_amount' => 'decimal:2',
        'installments' => 'integer',
        'origin_id' => 'integer',
        'payment_date' => 'datetime',
        'notified_at' => 'datetime',
        'treasury_processed_at' => 'datetime',
        'treasury_reversed_at' => 'datetime',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Etiqueta legible del origen del cobro.
     */
    public function originLabel(): string
    {
        return match ((string) $this->origin_type) {
            'negotiation' => 'Negociación' . ($this->origin_id ? ' #' . $this->origin_id : ''),
            'onli_sale' => 'Carrito' . ($this->origin_id ? ' #' . $this->origin_id : ''),
            'subscription' => 'Suscripción',
            default => 'MercadoPago',
        };
    }

    /**
     * Cursos o ítems pagados en una línea corta.
     */
    public function itemsLabel(): string
    {
        $items = collect($this->items ?: []);

        if ($items->isEmpty()) {
            return '—';
        }

        return $items->map(function ($item) {
            $courseId = $item['course_id'] ?? null;
            $name = trim((string) ($item['name'] ?? ''));

            if ($courseId) {
                return 'Curso #' . $courseId . ($name !== '' ? ' · ' . $name : '');
            }

            return $name !== '' ? $name : 'Ítem';
        })->implode(', ');
    }
}
