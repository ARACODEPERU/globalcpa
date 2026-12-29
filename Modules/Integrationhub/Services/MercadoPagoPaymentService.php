<?php

namespace Modules\Integrationhub\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Academic\Entities\AcaCourse;
use Modules\Commercial\Entities\CommercialNegotiation;
use Modules\Integrationhub\Entities\MercadoPagoPayment;
use Modules\Onlineshop\Entities\OnliItem;
use Modules\Onlineshop\Entities\OnliSale;
use Modules\Treasury\Entities\TreasurySourceMovement;
use Modules\Treasury\Services\FeeCalculator;
use Modules\Treasury\Services\FinancialMovement;
use Modules\Treasury\Services\PaymentAccountResolver;
use Modules\Treasury\Services\TreasuryAccountSyncService;
use Modules\Treasury\Services\TreasuryHooks;
use Modules\Treasury\Services\TreasuryIntegrationService;

/**
 * Registra los pagos de MercadoPago con su detalle y su efecto en Tesorería.
 *
 * - Antes de cobrar se crea una fila pendiente (`prepare`) con la referencia
 *   propia, la clave de idempotencia, el origen y los cursos.
 * - Con la respuesta de MercadoPago (cobro síncrono o webhook) se completa la
 *   fila con el estado, el monto bruto, la comisión, su IGV y el neto.
 * - Si el pago está aprobado, Tesorería registra el ingreso por el bruto y un
 *   egreso por la comisión más su IGV en la billetera MercadoPago, de modo que
 *   el neto coincide con lo que abona MercadoPago. Las claves únicas de
 *   `treasury_source_movements` impiden duplicar el libro si MercadoPago repite
 *   el aviso o si el cobro síncrono y el webhook llegan a la vez.
 * - Si el pago se reembolsa, se anula o hay contracargo, se revierten los
 *   movimientos de ese pago.
 */
class MercadoPagoPaymentService
{
    /**
     * Crea la fila pendiente antes de llamar a MercadoPago.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function prepare(array $attributes): MercadoPagoPayment
    {
        $gross = round((float) ($attributes['gross_amount'] ?? 0), 2);

        return MercadoPagoPayment::create([
            'external_reference' => $attributes['external_reference'] ?? (string) Str::uuid(),
            'idempotency_key' => $attributes['idempotency_key'] ?? (string) Str::uuid(),
            'origin_type' => $attributes['origin_type'] ?? null,
            'origin_id' => $attributes['origin_id'] ?? null,
            'status' => $attributes['status'] ?? 'pending',
            'currency' => strtoupper((string) ($attributes['currency'] ?? 'PEN')) ?: 'PEN',
            'installments' => $attributes['installments'] ?? null,
            'gross_amount' => $gross > 0 ? $gross : null,
            'mp_fee' => 0,
            'mp_fee_igv' => 0,
            'payer_email' => $attributes['payer_email'] ?? null,
            'items' => $attributes['items'] ?? null,
            'description' => $this->limit($attributes['description'] ?? null, 255),
        ]);
    }

    /**
     * Convierte el objeto de respuesta del SDK de MercadoPago en arreglo.
     *
     * @return array<string, mixed>
     */
    public static function payloadFromSdk(object|array $payment): array
    {
        if (is_array($payment)) {
            return $payment;
        }

        $encoded = json_encode($payment);
        $decoded = $encoded ? json_decode($encoded, true) : null;

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Completa o crea el pago con la respuesta de MercadoPago y aplica su
     * efecto en Tesorería. Es idempotente por id de pago de MercadoPago.
     *
     * @param  array<string, mixed>  $payment        Respuesta de MercadoPago.
     * @param  array<int, array<string, mixed>>|null  $items  Ítems autoritativos del origen.
     */
    public function registerGatewayPayment(
        object|array $payment,
        ?MercadoPagoPayment $prepared = null,
        bool $fromWebhook = false,
        ?int $originId = null,
        ?array $items = null,
    ): MercadoPagoPayment {
        $payload = is_array($payment) ? $payment : self::payloadFromSdk($payment);
        $providerId = trim((string) ($payload['id'] ?? ''));
        $externalReference = trim((string) ($payload['external_reference'] ?? ''));

        $row = $prepared?->exists ? MercadoPagoPayment::find($prepared->id) : null;

        if (! $row && $providerId !== '') {
            $row = MercadoPagoPayment::query()->where('provider_payment_id', $providerId)->first();
        }

        if (! $row && $externalReference !== '') {
            $row = MercadoPagoPayment::query()->where('external_reference', $externalReference)->first();
        }

        if (! $row) {
            // Pago anterior a esta integración: se identifica por la venta o
            // negociación que guardó el id de MercadoPago.
            [$originType, $resolvedOriginId] = $providerId !== ''
                ? $this->resolveOriginFromStoredPayment($providerId)
                : [null, null];

            $row = MercadoPagoPayment::create([
                'provider_payment_id' => $providerId !== '' ? $providerId : null,
                'external_reference' => $externalReference !== '' ? $externalReference : null,
                'origin_type' => $originType,
                'origin_id' => $originId ?? $resolvedOriginId,
                'status' => 'pending',
                'currency' => 'PEN',
                'mp_fee' => 0,
                'mp_fee_igv' => 0,
            ]);
        }

        if ($providerId !== '' && $row->provider_payment_id !== $providerId) {
            $row->provider_payment_id = $providerId;
        }

        if ($externalReference !== '' && blank($row->external_reference)) {
            $row->external_reference = $externalReference;
        }

        if ($originId && ! $row->origin_id) {
            $row->origin_id = $originId;
        }

        if ($items !== null && $items !== []) {
            $row->items = $items;
        }

        $status = mb_strtolower(trim((string) ($payload['status'] ?? $row->status ?? '')));
        if ($status !== '') {
            $row->status = $status;
        }

        $row->status_detail = $this->limit($payload['status_detail'] ?? $row->status_detail, 100);
        $row->payment_method_id = $this->limit($payload['payment_method_id'] ?? $row->payment_method_id, 60);
        $row->payment_type_id = $this->limit($payload['payment_type_id'] ?? $row->payment_type_id, 60);
        $row->currency = strtoupper((string) ($payload['currency_id'] ?? $row->currency ?? 'PEN')) ?: 'PEN';

        if (isset($payload['installments']) && $payload['installments'] !== '') {
            $row->installments = (int) $payload['installments'];
        }

        $gross = $payload['transaction_amount']
            ?? data_get($payload, 'transaction_details.total_paid_amount')
            ?? $row->gross_amount;

        if ($gross !== null && $gross !== '') {
            $row->gross_amount = round((float) $gross, 2);
        }

        $payerEmail = data_get($payload, 'payer.email')
            ?? data_get($payload, 'payer_email')
            ?? $row->payer_email;
        $row->payer_email = $this->limit($payerEmail, 255);

        $paymentDate = $payload['date_approved']
            ?? $payload['date_created']
            ?? data_get($payload, 'transaction_details.transaction_approved_date');

        if (filled($paymentDate)) {
            try {
                $row->payment_date = Carbon::parse((string) $paymentDate);
            } catch (\Throwable $e) {
                // Una fecha ilegible no impide registrar el pago.
            }
        }

        if (blank($row->description) && filled($payload['description'] ?? null)) {
            $row->description = $this->limit($payload['description'], 255);
        }

        // Montos: comisión, IGV y neto informados por MercadoPago. Si la
        // respuesta no trae el desglose (por ejemplo un aviso de estado), se
        // conserva el que ya estaba guardado.
        $hasFeeData = array_key_exists('fee_details', $payload) || array_key_exists('taxes_details', $payload);
        $feeBreakdown = $hasFeeData
            ? $this->feeBreakdown($payload)
            : [
                'fee' => round((float) $row->mp_fee, 2),
                'igv' => round((float) $row->mp_fee_igv, 2),
                'total' => round((float) $row->mp_fee + (float) $row->mp_fee_igv, 2),
            ];
        $row->mp_fee = $feeBreakdown['fee'];
        $row->mp_fee_igv = $feeBreakdown['igv'];

        $net = data_get($payload, 'transaction_details.net_received_amount');

        if ($net !== null && $net !== '') {
            $row->net_received_amount = round((float) $net, 2);
        } elseif ((float) $row->gross_amount > 0) {
            $row->net_received_amount = round(max(0, (float) $row->gross_amount - $feeBreakdown['total']), 2);
        }

        if (empty($row->items)) {
            $row->items = $this->itemsFromOrigin($row) ?: $this->itemsFromPayload($payload);
        }

        if ($fromWebhook && ! $row->notified_at) {
            $row->notified_at = now();
        }

        $row->payload = $payload;
        $row->last_synced_at = now();
        $row->save();

        $row->refresh();

        $this->applyTreasury($row);

        return $row->fresh();
    }

    /**
     * Busca un pago registrado por el id de MercadoPago.
     */
    public function findByProviderId(string $providerId): ?MercadoPagoPayment
    {
        return MercadoPagoPayment::query()
            ->where('provider_payment_id', $providerId)
            ->first();
    }

    /**
     * Efecto de un pago en Tesorería: ingreso por el bruto y egreso por la
     * comisión más su IGV. En reembolso, anulación o contracargo revierte.
     */
    public function applyTreasury(MercadoPagoPayment $payment): void
    {
        $status = mb_strtolower(trim((string) $payment->status));

        if (in_array($status, ['refunded', 'charged_back', 'cancelled'], true)) {
            $this->reverseTreasury($payment, $status);

            return;
        }

        if ($status !== 'approved') {
            return;
        }

        if ($payment->treasury_processed_at || $payment->treasury_status === 'reversed') {
            return;
        }

        if (! TreasuryHooks::enabled()) {
            return;
        }

        try {
            $account = app(PaymentAccountResolver::class)->walletForName('MercadoPago')
                ?: app(TreasuryAccountSyncService::class)->ensureMercadoPago();

            if (! $account) {
                $payment->forceFill([
                    'treasury_status' => 'failed',
                    'treasury_error' => 'No hay una cuenta de billetera MercadoPago activa en Tesorería.',
                ])->save();

                return;
            }

            $gross = round((float) $payment->gross_amount, 2);

            if ($gross <= 0) {
                $payment->forceFill([
                    'treasury_status' => 'failed',
                    'treasury_error' => 'El pago no tiene un monto bruto válido.',
                ])->save();

                return;
            }

            $currency = strtoupper((string) ($payment->currency ?: 'PEN')) ?: 'PEN';
            $rate = $this->exchangeRateFor($currency);
            $date = $payment->payment_date ?: now();
            $reference = 'MercadoPago #' . $payment->provider_payment_id;
            $methodId = $this->mercadoPagoMethodId();
            $service = app(TreasuryIntegrationService::class);

            $meta = [
                'provider_payment_id' => $payment->provider_payment_id,
                'origin_type' => $payment->origin_type,
                'origin_id' => $payment->origin_id,
                'gross_amount' => $gross,
                'mp_fee' => round((float) $payment->mp_fee, 2),
                'mp_fee_igv' => round((float) $payment->mp_fee_igv, 2),
                'net_received_amount' => $payment->net_received_amount !== null
                    ? round((float) $payment->net_received_amount, 2)
                    : null,
                'courses' => collect($payment->items ?: [])
                    ->filter(fn ($item) => ! empty($item['course_id']))
                    ->map(fn ($item) => [
                        'id' => (int) $item['course_id'],
                        'name' => (string) ($item['name'] ?? ''),
                    ])
                    ->values()
                    ->all(),
            ];

            // 1) Ingreso por el monto bruto que pagó el cliente.
            $income = $service->register(new FinancialMovement(
                module: TreasurySourceMovement::MODULE_SALES,
                sourceType: TreasurySourceMovement::SOURCE_MERCADOPAGO_PAYMENT,
                sourceId: (int) $payment->id,
                operation: 'mp_income',
                type: TreasurySourceMovement::TYPE_INCOME,
                amount: $gross,
                date: $date,
                sourceLine: 0,
                paymentMethodId: $methodId,
                currency: $currency,
                exchangeRate: $rate,
                reference: $reference,
                description: $this->movementDescription($payment),
                treasuryAccountId: (int) $account->id,
                meta: $meta,
            ));

            // 2) Egreso por la comisión de MercadoPago más su IGV.
            $fee = round((float) $payment->mp_fee, 2);
            $feeIgv = round((float) $payment->mp_fee_igv, 2);
            $feeTotal = round($fee + $feeIgv, 2);
            $feeBridge = null;

            if ($feeTotal > 0) {
                $feeBridge = $service->register(new FinancialMovement(
                    module: TreasurySourceMovement::MODULE_SALES,
                    sourceType: TreasurySourceMovement::SOURCE_MERCADOPAGO_PAYMENT,
                    sourceId: (int) $payment->id,
                    operation: 'mp_fee',
                    type: TreasurySourceMovement::TYPE_EXPENSE,
                    amount: $feeTotal,
                    date: $date,
                    sourceLine: 1,
                    paymentMethodId: $methodId,
                    currency: $currency,
                    exchangeRate: $rate,
                    reference: $reference,
                    description: $this->feeDescription($payment, $fee, $feeIgv),
                    treasuryAccountId: (int) $account->id,
                    meta: $meta + ['fee_amount' => $fee, 'igv_amount' => $feeIgv],
                ));
            }

            $income = $this->retryIfNeeded($service, $income);
            if ($feeBridge) {
                $feeBridge = $this->retryIfNeeded($service, $feeBridge);
            }

            $incomeOk = $income->status === TreasurySourceMovement::STATUS_PROCESSED;
            $feeOk = ! $feeBridge || $feeBridge->status === TreasurySourceMovement::STATUS_PROCESSED;

            if ($incomeOk && $feeOk) {
                $payment->forceFill([
                    'treasury_processed_at' => now(),
                    'treasury_status' => 'processed',
                    'treasury_error' => null,
                ])->save();
            } else {
                $message = $income->error_message
                    ?: ($feeBridge?->error_message ?: 'El movimiento quedó pendiente en Tesorería.');

                $payment->forceFill([
                    'treasury_status' => 'failed',
                    'treasury_error' => mb_substr((string) $message, 0, 900),
                ])->save();
            }
        } catch (\Throwable $e) {
            Log::warning('[IntegrationHub] No se registró el pago de MercadoPago en Tesorería', [
                'payment_id' => $payment->id,
                'provider_payment_id' => $payment->provider_payment_id,
                'error' => $e->getMessage(),
            ]);

            $payment->forceFill([
                'treasury_status' => 'failed',
                'treasury_error' => mb_substr($e->getMessage(), 0, 900),
            ])->save();
        }
    }

    /**
     * Revierte los movimientos del pago (reembolso, anulación o contracargo).
     */
    private function reverseTreasury(MercadoPagoPayment $payment, string $status): void
    {
        if ($payment->treasury_status === 'reversed') {
            return;
        }

        if (! $payment->treasury_processed_at) {
            if ($payment->treasury_status !== 'processed') {
                $payment->forceFill([
                    'treasury_status' => 'reversed',
                    'treasury_reversed_at' => now(),
                ])->save();
            }

            return;
        }

        try {
            app(TreasuryIntegrationService::class)->reverseOrigin(
                TreasurySourceMovement::MODULE_SALES,
                TreasurySourceMovement::SOURCE_MERCADOPAGO_PAYMENT,
                (int) $payment->id,
                'Pago MercadoPago ' . $status,
                null
            );

            $payment->forceFill([
                'treasury_status' => 'reversed',
                'treasury_reversed_at' => now(),
                'treasury_error' => null,
            ])->save();
        } catch (\Throwable $e) {
            Log::warning('[IntegrationHub] No se revirtió el pago de MercadoPago en Tesorería', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            $payment->forceFill([
                'treasury_error' => mb_substr($e->getMessage(), 0, 900),
            ])->save();
        }
    }

    /**
     * Reintenta un movimiento que quedó pendiente o con error.
     */
    private function retryIfNeeded(TreasuryIntegrationService $service, TreasurySourceMovement $bridge): TreasurySourceMovement
    {
        if (! in_array($bridge->status, [
            TreasurySourceMovement::STATUS_PENDING,
            TreasurySourceMovement::STATUS_FAILED,
        ], true)) {
            return $bridge;
        }

        try {
            return $service->process($bridge);
        } catch (\Throwable $e) {
            return $bridge;
        }
    }

    /**
     * Comisión e IGV a partir de `fee_details`. MercadoPago suele informar la
     * comisión con su IGV incluido: se separa la base (monto / 1.18) y el 18 %
     * de IGV. Si la API trae un desglose de impuestos explícito, se usa ese.
     *
     * @param  array<string, mixed>  $payload
     * @return array{fee: float, igv: float, total: float}
     */
    private function feeBreakdown(array $payload): array
    {
        $feeDetails = collect($payload['fee_details'] ?? [])->filter(fn ($fee) => is_array($fee));
        $feeTotal = round($feeDetails->sum(fn ($fee) => (float) ($fee['amount'] ?? 0)), 2);

        if ($feeTotal <= 0) {
            return ['fee' => 0.0, 'igv' => 0.0, 'total' => 0.0];
        }

        $feeCommission = 0.0;
        $feeIgvLine = 0.0;

        foreach ($feeDetails as $fee) {
            $type = mb_strtolower((string) ($fee['type'] ?? $fee['reason'] ?? ''));
            $amount = (float) ($fee['amount'] ?? 0);

            if (str_contains($type, 'iva') || str_contains($type, 'igv')) {
                $feeIgvLine += $amount;
            } else {
                $feeCommission += $amount;
            }
        }

        $taxIgv = 0.0;

        foreach ((array) ($payload['taxes_details'] ?? []) as $tax) {
            if (! is_array($tax)) {
                continue;
            }

            $type = mb_strtolower((string) ($tax['type'] ?? $tax['name'] ?? ''));

            if (str_contains($type, 'iva') || str_contains($type, 'igv')) {
                $taxIgv += (float) ($tax['amount'] ?? 0);
            }
        }

        if ($feeIgvLine > 0) {
            $igv = round($feeIgvLine, 2);
            $commission = round(max(0, $feeCommission), 2);
        } elseif ($taxIgv > 0) {
            $igv = round(min($taxIgv, $feeTotal), 2);
            $commission = $feeCommission > 0
                ? round(max(0, $feeCommission), 2)
                : round(max(0, $feeTotal - $igv), 2);
        } else {
            $commission = round($feeTotal / (1 + FeeCalculator::IGV_RATE), 2);
            $igv = round(max(0, $feeTotal - $commission), 2);
        }

        return [
            'fee' => $commission,
            'igv' => $igv,
            'total' => round($commission + $igv, 2),
        ];
    }

    /**
     * Ítems de una negociación: curso o servicio con su id y precio.
     *
     * @return array<int, array<string, mixed>>
     */
    public function itemsFromNegotiation(CommercialNegotiation $negotiation): array
    {
        $negotiation->loadMissing('items');

        return $negotiation->items->map(function ($item) {
            $entity = (string) ($item->entity_name_product ?? '');
            $isCourse = $item->item_type === 'course'
                || $entity === AcaCourse::class
                || $entity === 'Modules-Academic-Entities-AcaCourse';

            return [
                'id' => $item->item_id ? (int) $item->item_id : null,
                'course_id' => $isCourse && $item->item_id ? (int) $item->item_id : null,
                'name' => trim((string) $item->title),
                'type' => (string) ($item->item_type ?: ($isCourse ? 'course' : 'item')),
                'price' => round((float) $item->price, 2),
                'quantity' => 1,
                'entity' => $entity ?: null,
            ];
        })->values()->all();
    }

    /**
     * Ítems de una venta online a partir de su detalle.
     *
     * @return array<int, array<string, mixed>>
     */
    public function itemsFromOnliSale(OnliSale $sale): array
    {
        $sale->loadMissing('details.item');
        $courseClasses = $this->courseEntityNames();

        return $sale->details->map(function ($detail) use ($courseClasses) {
            $entity = trim((string) ($detail->entitie ?? ''));
            $isCourse = in_array($entity, $courseClasses, true);
            $name = trim((string) ($detail->item?->name ?? ''));

            if ($name === '' && $detail->item_id) {
                if ($isCourse) {
                    $name = trim((string) (AcaCourse::find($detail->item_id)?->description ?? ''));
                } else {
                    $name = trim((string) (\App\Models\Product::find($detail->item_id)?->description ?? ''));
                }
            }

            return [
                'id' => (int) ($detail->item_id ?: $detail->onli_item_id),
                'course_id' => $isCourse && $detail->item_id ? (int) $detail->item_id : null,
                'name' => $name ?: ('Ítem #' . $detail->item_id),
                'type' => $isCourse ? 'course' : 'product',
                'price' => round((float) $detail->price, 2),
                'quantity' => (int) ($detail->quantity ?: 1),
                'entity' => $entity ?: null,
            ];
        })->values()->all();
    }

    /**
     * Ítems del carrito público antes de cobrar (colección de OnliItem).
     *
     * @param  iterable<int, OnliItem>  $items
     * @return array<int, array<string, mixed>>
     */
    public function itemsFromOnlineItems(iterable $items): array
    {
        $courseClasses = $this->courseEntityNames();
        $result = [];

        foreach ($items as $item) {
            $entity = trim((string) ($item->entitie ?? ''));
            $isCourse = in_array($entity, $courseClasses, true);
            $courseId = $isCourse && $item->item_id ? (int) $item->item_id : null;

            $result[] = [
                'id' => (int) ($item->item_id ?: $item->id),
                'course_id' => $courseId,
                'name' => trim((string) $item->name),
                'type' => $isCourse ? 'course' : 'product',
                'price' => round((float) $item->price, 2),
                'quantity' => 1,
                'entity' => $entity ?: null,
            ];
        }

        return $result;
    }

    /**
     * Ítems del carrito con sesión (Académico) antes de cobrar.
     *
     * @param  array<int, array<string, mixed>>  $products
     * @return array<int, array<string, mixed>>
     */
    public function itemsFromCourses(array $products): array
    {
        $ids = collect($products)
            ->map(fn ($product) => (int) data_get($product, 'id', 0))
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if ($ids === []) {
            return [];
        }

        $courses = AcaCourse::query()->whereIn('id', $ids)->get()->keyBy('id');

        return collect($ids)->map(function (int $id) use ($courses) {
            $course = $courses->get($id);

            return [
                'id' => $id,
                'course_id' => $id,
                'name' => trim((string) ($course?->description ?? ('Curso #' . $id))),
                'type' => 'course',
                'price' => round((float) ($course?->price ?? 0), 2),
                'quantity' => 1,
                'entity' => AcaCourse::class,
            ];
        })->values()->all();
    }

    /**
     * Resuelve los ítems desde el origen cuando el pago no los traía.
     *
     * @return array<int, array<string, mixed>>
     */
    private function itemsFromOrigin(MercadoPagoPayment $payment): array
    {
        if ($payment->origin_type === 'negotiation' && $payment->origin_id) {
            $negotiation = CommercialNegotiation::find($payment->origin_id);

            return $negotiation ? $this->itemsFromNegotiation($negotiation) : [];
        }

        if ($payment->origin_type === 'onli_sale' && $payment->origin_id) {
            $sale = OnliSale::find($payment->origin_id);

            return $sale ? $this->itemsFromOnliSale($sale) : [];
        }

        return [];
    }

    /**
     * Ítems informados por MercadoPago en additional_info.items.
     *
     * @param  array<string, mixed>  $payload
     * @return array<int, array<string, mixed>>
     */
    private function itemsFromPayload(array $payload): array
    {
        return collect(data_get($payload, 'additional_info.items', []))
            ->filter(fn ($item) => is_array($item))
            ->map(fn (array $item) => [
                'id' => $item['id'] ?? null,
                'course_id' => null,
                'name' => trim((string) ($item['title'] ?? 'Ítem')),
                'type' => 'item',
                'price' => round((float) ($item['unit_price'] ?? 0), 2),
                'quantity' => (int) ($item['quantity'] ?? 1),
                'entity' => null,
            ])
            ->values()
            ->all();
    }

    /**
     * Busca a qué venta o negociación corresponde un pago anterior a la tabla.
     *
     * @return array{0: string|null, 1: int|null}
     */
    private function resolveOriginFromStoredPayment(string $providerId): array
    {
        try {
            if (class_exists(OnliSale::class)) {
                $sale = OnliSale::query()->where('mercado_payment_id', $providerId)->first();
                if ($sale) {
                    return ['onli_sale', (int) $sale->id];
                }
            }

            if (class_exists(CommercialNegotiation::class)) {
                $negotiation = CommercialNegotiation::query()->where('mercado_payment_id', $providerId)->first();
                if ($negotiation) {
                    return ['negotiation', (int) $negotiation->id];
                }
            }
        } catch (\Throwable $e) {
            // Sin origen identificable el pago se guarda igual.
        }

        return [null, null];
    }

    /**
     * Descripción del movimiento de ingreso con el origen y los cursos.
     */
    private function movementDescription(MercadoPagoPayment $payment): string
    {
        $parts = ['Pago MercadoPago #' . $payment->provider_payment_id];

        $origin = match ((string) $payment->origin_type) {
            'negotiation' => 'Negociación' . ($payment->origin_id ? ' #' . $payment->origin_id : ''),
            'onli_sale' => 'Carrito' . ($payment->origin_id ? ' #' . $payment->origin_id : ''),
            'subscription' => 'Suscripción',
            default => null,
        };

        if ($origin) {
            $parts[] = $origin;
        }

        $courses = collect($payment->items ?: [])
            ->filter(fn ($item) => ! empty($item['course_id']))
            ->map(fn ($item) => 'Curso #' . $item['course_id']
                . (filled($item['name'] ?? null) ? ' ' . $item['name'] : ''))
            ->unique()
            ->values();

        if ($courses->isNotEmpty()) {
            $parts[] = 'Cursos: ' . ($courses->count() > 2
                ? $courses->take(2)->implode(', ') . ' y ' . ($courses->count() - 2) . ' más'
                : $courses->implode(', '));
        }

        return mb_substr(implode(' · ', $parts), 0, 250);
    }

    /**
     * Descripción del egreso por comisión.
     */
    private function feeDescription(MercadoPagoPayment $payment, float $fee, float $igv): string
    {
        return mb_substr(
            'Comisión MercadoPago #' . $payment->provider_payment_id
            . ' · comisión ' . number_format($fee, 2, '.', ',')
            . ' + IGV ' . number_format($igv, 2, '.', ','),
            0,
            250
        );
    }

    private function exchangeRateFor(string $currency): ?float
    {
        if ($currency === 'PEN') {
            return null;
        }

        try {
            $rate = app(\Modules\Sales\Services\ExchangeRateService::class)->getCurrentRate($currency);

            return $rate && (float) ($rate['rate'] ?? 0) > 0 ? (float) $rate['rate'] : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function mercadoPagoMethodId(): ?int
    {
        try {
            return app(\Modules\Treasury\Services\TreasuryPaymentMethodService::class)->mercadoPagoMethodId();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * @return array<int, string>
     */
    private function courseEntityNames(): array
    {
        return array_values(array_unique([
            AcaCourse::class,
            OnliItem::COURSE_ENTITIE,
            'Modules\\Academic\\Entities\\AcaCourse',
        ]));
    }

    private function limit(mixed $value, int $max): ?string
    {
        $text = trim((string) ($value ?? ''));

        return $text !== '' ? mb_substr($text, 0, $max) : null;
    }
}
