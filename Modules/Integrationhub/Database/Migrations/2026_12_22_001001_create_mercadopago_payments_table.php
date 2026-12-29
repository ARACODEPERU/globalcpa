<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registro de los pagos cobrados con MercadoPago (negociaciones, carrito web y
 * carrito con sesión) con el monto que pagó el cliente, la comisión, el IGV, el
 * neto que llegó a la cuenta y los cursos pagados.
 *
 * La fila se crea antes de llamar a MercadoPago (estado pending, con
 * external_reference e idempotency_key propios) y se completa cuando responde
 * el cobro síncrono o el webhook. El id de MercadoPago es único para que un
 * aviso repetido no duplique el pago ni el movimiento de Tesorería.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mercadopago_payments')) {
            return;
        }

        Schema::create('mercadopago_payments', function (Blueprint $table) {
            $table->id();
            $table->string('provider_payment_id', 64)->nullable()->unique()->comment('ID del pago en MercadoPago');
            $table->string('external_reference', 100)->nullable()->unique()->comment('Referencia propia enviada a MercadoPago');
            $table->string('idempotency_key', 100)->nullable()->comment('X-Idempotency-Key usado al crear el cobro');
            $table->string('origin_type', 30)->nullable()->comment('negotiation, onli_sale, subscription');
            $table->unsignedBigInteger('origin_id')->nullable()->comment('ID de la negociación, venta online o suscripción');
            $table->string('status', 30)->nullable();
            $table->string('status_detail', 100)->nullable();
            $table->string('payment_method_id', 60)->nullable();
            $table->string('payment_type_id', 60)->nullable();
            $table->string('currency', 3)->default('PEN');
            $table->unsignedSmallInteger('installments')->nullable();
            $table->decimal('gross_amount', 12, 2)->nullable()->comment('Monto bruto que pagó el cliente');
            $table->decimal('mp_fee', 12, 2)->default(0)->comment('Comisión de MercadoPago sin IGV');
            $table->decimal('mp_fee_igv', 12, 2)->default(0)->comment('IGV de la comisión de MercadoPago');
            $table->decimal('net_received_amount', 12, 2)->nullable()->comment('Neto abonado por MercadoPago');
            $table->string('payer_email')->nullable();
            $table->json('items')->nullable()->comment('Cursos o ítems pagados: id, course_id, nombre, precio');
            $table->string('description')->nullable();
            $table->json('payload')->nullable()->comment('Respuesta relevante de MercadoPago');
            $table->timestamp('payment_date')->nullable();
            $table->timestamp('notified_at')->nullable()->comment('Fecha en que llegó el webhook');
            $table->timestamp('treasury_processed_at')->nullable();
            $table->timestamp('treasury_reversed_at')->nullable();
            $table->string('treasury_status', 20)->nullable()->comment('processed, reversed, failed, ignored');
            $table->text('treasury_error')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index(['origin_type', 'origin_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mercadopago_payments');
    }
};
