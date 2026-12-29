<script setup>
    import AppLayout from '@/Layouts/Vristo/AppLayout.vue';
    import Navigation from '@/Components/vristo/layout/Navigation.vue';
    import { Head, router } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import {
        faRotate,
        faTriangleExclamation,
        faCircleCheck,
        faCreditCard,
    } from '@fortawesome/free-solid-svg-icons';

    const props = defineProps({
        movements: { type: Array, default: () => [] },
        counts: { type: Object, default: () => ({}) },
        mercadopagoPayments: { type: Array, default: () => [] },
    });

    const mpSummary = computed(() => {
        const rows = props.mercadopagoPayments || [];
        return {
            total: rows.length,
            processed: rows.filter((row) => row.treasury_status === 'processed').length,
            reversed: rows.filter((row) => row.treasury_status === 'reversed').length,
            pending: rows.filter((row) => !row.treasury_status || row.treasury_status === 'failed').length,
        };
    });

    const mpTreasuryLabel = (status) => ({
        processed: 'En el libro',
        reversed: 'Reversado',
        failed: 'Con error',
        ignored: 'Ignorado',
    }[status] || 'Pendiente');

    const mpTreasuryClass = (status) => ({
        processed: 'bg-success/10 text-success',
        reversed: 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
        failed: 'bg-danger/10 text-danger',
        ignored: 'bg-warning/10 text-warning',
    }[status] || 'bg-warning/10 text-warning');

    const mpStatusClass = (status) => ({
        approved: 'bg-success/10 text-success',
        pending: 'bg-warning/10 text-warning',
        in_process: 'bg-warning/10 text-warning',
        rejected: 'bg-danger/10 text-danger',
        cancelled: 'bg-danger/10 text-danger',
        refunded: 'bg-danger/10 text-danger',
        charged_back: 'bg-danger/10 text-danger',
    }[status] || 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300');

    const money = (value, currency = 'PEN') => {
        try {
            return new Intl.NumberFormat('es-PE', { style: 'currency', currency }).format(value || 0);
        } catch (e) {
            return `${currency} ${Number(value || 0).toFixed(2)}`;
        }
    };

    const notifyFlash = (page) => {
        const flash = page?.props?.flash || {};
        if (flash.error) window.alertaSistema('Quedaron movimientos con error', flash.error, 'error');
        else if (flash.success) window.alertaSistema('Reintento completado', flash.success, 'success');
    };

    const retry = (movement) => {
        router.post(route('treasury_integration_retry'), { movement_id: movement.id }, {
            preserveScroll: true,
            onSuccess: notifyFlash,
        });
    };

    const retryAll = async () => {
        const result = await window.alertaSistema(
            'Reintentar todo',
            'Se reprocesarán los movimientos fallidos y pendientes. La clave única impide duplicar el libro.',
            'question',
            { duration: 0, showCancelButton: true, confirmButtonText: 'Sí, reintentar', cancelButtonText: 'Cancelar' }
        );

        if (!result?.isConfirmed) return;

        router.post(route('treasury_integration_retry'), {}, {
            preserveScroll: true,
            onSuccess: notifyFlash,
        });
    };

    const statusClass = (status) => ({
        failed: 'bg-danger/10 text-danger',
        pending: 'bg-warning/10 text-warning',
        processing: 'bg-primary/10 text-primary',
    }[status] || 'bg-gray-100 text-gray-600');
</script>

<template>
    <AppLayout title="Integración de tesorería">
        <Head title="Tesorería · Integración">
            <meta name="aracodito-view" content="new" />
        </Head>
        <Navigation>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><span>Tesorería</span></li>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><span>Integración</span></li>
        </Navigation>

        <div class="mt-5 space-y-5">
            <div class="panel flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Movimientos que no llegaron al libro</h2>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                        Ventas, cuotas o pagos rechazados por periodo cerrado, moneda sin tipo de cambio o error de escritura.
                        Reintentar es seguro: la clave única evita duplicados.
                    </p>
                </div>
                <button type="button" class="btn btn-primary" :disabled="movements.length === 0" @click="retryAll">
                    <font-awesome-icon :icon="faRotate" class="mr-1" /> Reintentar todo
                </button>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Con error</p>
                    <p class="mt-2 text-2xl font-bold text-danger">{{ counts.failed || 0 }}</p>
                </div>
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pendientes</p>
                    <p class="mt-2 text-2xl font-bold text-warning">{{ counts.pending || 0 }}</p>
                </div>
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Procesados</p>
                    <p class="mt-2 text-2xl font-bold text-success">{{ counts.processed || 0 }}</p>
                </div>
            </div>

            <!-- Pagos MercadoPago con su comisión, IGV, neto y cursos -->
            <div class="panel overflow-hidden p-0">
                <div class="flex flex-col gap-2 border-b border-gray-200 p-5 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-800 dark:text-white">
                            <font-awesome-icon :icon="faCreditCard" class="text-primary" />
                            Pagos MercadoPago
                        </h2>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                            Monto bruto, comisión, IGV, neto y cursos de los últimos pagos de negociaciones y carrito.
                            El ingreso se registra por el bruto y la comisión más su IGV como egreso.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="rounded-md bg-success/10 px-2.5 py-1 font-medium text-success">En el libro: {{ mpSummary.processed }}</span>
                        <span class="rounded-md bg-warning/10 px-2.5 py-1 font-medium text-warning">Pendientes: {{ mpSummary.pending }}</span>
                        <span class="rounded-md bg-gray-200 px-2.5 py-1 font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">Reversados: {{ mpSummary.reversed }}</span>
                    </div>
                </div>

                <div v-if="mercadopagoPayments.length === 0" class="p-8 text-center text-sm text-gray-500">
                    <font-awesome-icon :icon="faCreditCard" class="mr-1" />
                    Todavía no hay pagos de MercadoPago registrados.
                </div>

                <!-- Tabla en pantallas medianas y grandes -->
                <div v-else class="table-responsive hidden md:block">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/60">
                                <th>Fecha / Pago</th>
                                <th>Origen y cursos</th>
                                <th class="text-right">Bruto</th>
                                <th class="text-right">Comisión</th>
                                <th class="text-right">IGV</th>
                                <th class="text-right">Neto</th>
                                <th>Estado</th>
                                <th>Tesorería</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="payment in mercadopagoPayments" :key="payment.id" class="align-top">
                                <td class="text-sm">
                                    <p class="font-medium">{{ payment.payment_date || '—' }}</p>
                                    <p class="text-xs text-gray-500">MP #{{ payment.provider_payment_id || 'pendiente' }}</p>
                                    <p v-if="payment.payer_email" class="text-xs text-gray-500">{{ payment.payer_email }}</p>
                                </td>
                                <td class="max-w-[280px] text-sm">
                                    <p class="font-medium">{{ payment.origin }}</p>
                                    <p class="break-words text-xs text-gray-500">{{ payment.items }}</p>
                                </td>
                                <td class="whitespace-nowrap text-right font-semibold">{{ money(payment.gross_amount, payment.currency) }}</td>
                                <td class="whitespace-nowrap text-right text-sm">{{ money(payment.mp_fee, payment.currency) }}</td>
                                <td class="whitespace-nowrap text-right text-sm">{{ money(payment.mp_fee_igv, payment.currency) }}</td>
                                <td class="whitespace-nowrap text-right font-semibold text-success">
                                    {{ payment.net_received_amount !== null ? money(payment.net_received_amount, payment.currency) : '—' }}
                                </td>
                                <td>
                                    <span class="rounded-md px-2 py-1 text-xs font-medium" :class="mpStatusClass(payment.status)">
                                        {{ payment.status || 'pendiente' }}
                                    </span>
                                </td>
                                <td class="text-xs">
                                    <span class="inline-flex items-center gap-1 rounded-md px-2 py-1 font-medium" :class="mpTreasuryClass(payment.treasury_status)">
                                        {{ mpTreasuryLabel(payment.treasury_status) }}
                                    </span>
                                    <p v-if="payment.treasury_error" class="mt-1 max-w-[220px] break-words text-danger">{{ payment.treasury_error }}</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tarjetas en móvil -->
                <div v-if="mercadopagoPayments.length > 0" class="space-y-3 p-4 md:hidden">
                    <div v-for="payment in mercadopagoPayments" :key="'m-' + payment.id" class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold">{{ payment.origin }}</p>
                                <p class="text-xs text-gray-500">MP #{{ payment.provider_payment_id || 'pendiente' }} · {{ payment.payment_date || '—' }}</p>
                            </div>
                            <span class="rounded-md px-2 py-0.5 text-[11px] font-medium" :class="mpStatusClass(payment.status)">
                                {{ payment.status || 'pendiente' }}
                            </span>
                        </div>
                        <p class="mt-1 break-words text-xs text-gray-500">{{ payment.items }}</p>
                        <dl class="mt-2 grid grid-cols-2 gap-1 text-xs">
                            <div><dt class="text-gray-500">Bruto</dt><dd class="font-semibold">{{ money(payment.gross_amount, payment.currency) }}</dd></div>
                            <div><dt class="text-gray-500">Neto</dt><dd class="font-semibold text-success">{{ payment.net_received_amount !== null ? money(payment.net_received_amount, payment.currency) : '—' }}</dd></div>
                            <div><dt class="text-gray-500">Comisión</dt><dd>{{ money(payment.mp_fee, payment.currency) }}</dd></div>
                            <div><dt class="text-gray-500">IGV</dt><dd>{{ money(payment.mp_fee_igv, payment.currency) }}</dd></div>
                        </dl>
                        <p class="mt-2 text-xs">
                            <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 font-medium" :class="mpTreasuryClass(payment.treasury_status)">
                                {{ mpTreasuryLabel(payment.treasury_status) }}
                            </span>
                        </p>
                        <p v-if="payment.treasury_error" class="mt-1 break-words text-xs text-danger">{{ payment.treasury_error }}</p>
                    </div>
                </div>
            </div>

            <div class="panel overflow-hidden p-0">
                <div class="flex flex-col gap-2 border-b border-gray-200 p-5 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Movimientos que requieren reintento</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Movimientos de integración que no llegaron al libro.
                    </p>
                </div>
                <div class="table-responsive">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/60">
                                <th>Origen</th>
                                <th>Fecha</th>
                                <th class="text-right">Monto</th>
                                <th>Estado</th>
                                <th class="min-w-[260px]">Error</th>
                                <th class="text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="movements.length === 0">
                                <td colspan="6" class="py-8 text-center text-sm text-gray-500">
                                    <font-awesome-icon :icon="faCircleCheck" class="mr-1 text-success" />
                                    Todo está registrado en el libro.
                                </td>
                            </tr>
                            <tr v-for="movement in movements" :key="movement.id" class="align-top">
                                <td class="text-sm">
                                    <p class="font-medium">{{ movement.module }} · {{ movement.source_type }} #{{ movement.source_id }}</p>
                                    <p class="text-xs text-gray-500">{{ movement.operation }} · {{ movement.description || movement.reference || 'Sin detalle' }}</p>
                                </td>
                                <td class="whitespace-nowrap text-sm">{{ movement.movement_date }}</td>
                                <td class="text-right font-semibold">{{ money(movement.amount, movement.currency) }}</td>
                                <td>
                                    <span class="rounded-md px-2 py-1 text-xs font-medium" :class="statusClass(movement.status)">
                                        {{ movement.status }}
                                    </span>
                                </td>
                                <td class="text-xs">
                                    <span v-if="movement.error" class="inline-flex items-start gap-1 text-danger">
                                        <font-awesome-icon :icon="faTriangleExclamation" class="mt-0.5" />
                                        {{ movement.error }}
                                    </span>
                                    <span v-else class="text-gray-400">—</span>
                                </td>
                                <td class="text-right">
                                    <button type="button" class="btn btn-sm btn-outline-primary" @click="retry(movement)">
                                        <font-awesome-icon :icon="faRotate" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
