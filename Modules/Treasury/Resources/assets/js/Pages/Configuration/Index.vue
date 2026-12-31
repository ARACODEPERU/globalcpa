<script setup>
    import AppLayout from '@/Layouts/Vristo/AppLayout.vue';
    import Navigation from '@/Components/vristo/layout/Navigation.vue';
    import { Head, router, useForm } from '@inertiajs/vue3';
    import InputLabel from '@/Components/InputLabel.vue';
    import InputError from '@/Components/InputError.vue';
    import PrimaryButton from '@/Components/PrimaryButton.vue';
    import { computed, ref } from 'vue';
    import {
        faTriangleExclamation,
        faLock,
        faCircleInfo,
        faCopy,
        faCheck,
        faKey,
        faArrowUpRightFromSquare,
        faCircleCheck,
    } from '@fortawesome/free-solid-svg-icons';

    const props = defineProps({
        settings: { type: Object, required: true },
        history: { type: Array, default: () => [] },
        canManage: { type: Boolean, default: false },
        mercadopago: { type: Object, default: () => ({ fields: {}, webhook_url: '', panel_url: '', forward: { base_ready: false, configured: false, active: false, url: null } }) },
    });

    const fecha = (value) => {
        if (!value) return '—';
        const [day] = [String(value).split(' ')[0]];
        const [year, month, dia] = day.split('-');
        return year && month && dia ? `${dia}/${month}/${year}` : value;
    };

    const form = useForm({
        password: '',
        enabled: Boolean(props.settings.enabled),
        starts_on: props.settings.starts_on || null,
    });

    const desactivando = computed(() => Boolean(props.settings.enabled) && !form.enabled);

    const ayuda = () => {
        window.alertaSistema(
            'Cómo funciona Tesorería',
            'Tesorería arranca desde la fecha de inicio que fijes aquí: los movimientos y comprobantes anteriores no cuentan para saldos, proyecciones ni reportes, pero se conservan en la base. El corte no filtra las conciliaciones ni los periodos ya cerrados, porque son actas contables, y tampoco borra la auditoría. El saldo inicial de cada cuenta sigue sumando: para arrancar en cero, déjalo en 0 o en el saldo real a esa fecha. Si desactivas el módulo, todas sus pantallas dejan de responder hasta que lo vuelvas a activar; los datos no se borran. Cada cambio pide tu contraseña y queda en la auditoría con tu usuario, la fecha y la hora.',
            'info',
            { duration: 0 }
        );
    };

    // ---------------------------------------------------------------------
    // Credenciales de MercadoPago (se guardan en IntegrationHub)
    // ---------------------------------------------------------------------
    const mpForm = useForm({
        public_key: '',
        access_token: '',
        webhook_secret: '',
        test_public_key: '',
        test_access_token: '',
    });

    const urlCopiada = ref(false);
    const borrandoCampo = ref('');

    const forwardBaseReady = computed(() => Boolean(props.mercadopago.forward?.base_ready));
    const forwardActive = computed(() => Boolean(props.mercadopago.forward?.active));

    const fwForm = useForm({
        webhook_url: props.mercadopago.forward?.url || '',
    });

    const guardarForward = async () => {
        if (fwForm.processing || !props.canManage || !forwardBaseReady.value) return;

        const persist = () => new Promise((resolve, reject) => {
            fwForm.post(route('treasury_configuration_mercadopago_forward'), {
                preserveScroll: true,
                onSuccess: (page) => {
                    const flash = page?.props?.flash || {};
                    if (flash.error) {
                        reject(new Error(flash.error));
                        return;
                    }
                    resolve(flash.success || 'URL del webhook de destino guardada.');
                },
                onError: (errors) => reject(new Error(Object.values(errors || {})[0] || 'Revisa la URL ingresada.')),
            });
        });

        const result = await window.alertaSistema(
            'Guardar webhook de destino',
            'Desde ahora, cada notificación de pago recibida de MercadoPago se reenviará a esta URL junto con los cursos y la persona que pagó. ¿Continuar?',
            'question',
            {
                duration: 0,
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar',
                loadingText: 'Guardando URL...',
                successMessage: 'URL del webhook de destino guardada.',
                errorMessage: 'No se pudo guardar la URL.',
                showLoaderOnConfirm: true,
                onConfirm: async () => ({ message: await persist(), type: 'success' }),
                preConfirm: () => persist(),
            }
        );

        if (!result?.isConfirmed) return;
        if (window.alertaSistema.enAracodito?.()) return;
        if (result.value) window.alertaSistema('URL guardada', result.value, 'success');
    };

    const mpInputs = [
        {
            key: 'public_key',
            label: 'Public Key',
            secret: false,
            required: true,
            placeholder: 'APP_USR-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx',
            help: 'Se usa en el formulario de tarjeta. En MercadoPago: Tus integraciones → tu aplicación → Credenciales de producción → Public Key.',
        },
        {
            key: 'access_token',
            label: 'Access Token de producción',
            secret: true,
            required: true,
            placeholder: 'APP_USR-xxxxxxxxxxxxxxxxxxxxxxxx',
            help: 'Lo usa el servidor para cobrar y consultar cada pago. Está en la misma pantalla de Credenciales de producción. Debe ser de la misma cuenta que la Public Key.',
        },
        {
            key: 'webhook_secret',
            label: 'Clave secreta del webhook',
            secret: true,
            required: true,
            placeholder: 'Clave secreta que muestra MercadoPago en Webhooks',
            help: 'Con esta clave se valida la firma x-signature de cada aviso. Se obtiene en MercadoPago → tu aplicación → Webhooks → Configurar notificaciones (ver pasos abajo).',
        },
        {
            key: 'test_public_key',
            label: 'Public Key de prueba (opcional)',
            secret: false,
            required: false,
            placeholder: 'TEST-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx',
            help: 'Solo para probar en modo prueba. Está en Credenciales de prueba de la misma aplicación.',
        },
        {
            key: 'test_access_token',
            label: 'Access Token de prueba (opcional)',
            secret: true,
            required: false,
            placeholder: 'TEST-xxxxxxxxxxxxxxxxxxxxxxxx',
            help: 'Solo para probar en modo prueba. No se usa en producción.',
        },
    ];

    const mpField = (key) => props.mercadopago.fields?.[key] || {};

    const copiarWebhook = async () => {
        try {
            await navigator.clipboard.writeText(props.mercadopago.webhook_url || '');
            urlCopiada.value = true;
            setTimeout(() => (urlCopiada.value = false), 2500);
            window.alertaSistema('URL copiada', 'Pega esta URL en MercadoPago → Webhooks → Configurar notificaciones.', 'success');
        } catch (e) {
            window.alertaSistema('No se pudo copiar', 'Selecciona la URL y cópiala a mano.', 'warning');
        }
    };

    const guardarMercadoPago = async () => {
        if (mpForm.processing || !props.canManage) return;

        const persist = () => new Promise((resolve, reject) => {
            mpForm.post(route('treasury_configuration_mercadopago_update'), {
                preserveScroll: true,
                onSuccess: (page) => {
                    const flash = page?.props?.flash || {};
                    mpForm.reset();
                    if (flash.error) {
                        reject(new Error(flash.error));
                        return;
                    }
                    resolve(flash.success || 'Credenciales de MercadoPago guardadas.');
                },
                onError: (errors) => reject(new Error(Object.values(errors || {})[0] || 'Revisa los datos ingresados.')),
            });
        });

        const result = await window.alertaSistema(
            'Guardar credenciales de MercadoPago',
            'Se guardan en la integración MercadoPago de IntegrationHub. Los campos vacíos conservan el valor que ya tienen. ¿Continuar?',
            'question',
            {
                duration: 0,
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar',
                loadingText: 'Guardando credenciales...',
                successMessage: 'Credenciales de MercadoPago guardadas.',
                errorMessage: 'No se pudieron guardar las credenciales.',
                showLoaderOnConfirm: true,
                onConfirm: async () => ({ message: await persist(), type: 'success' }),
                preConfirm: () => persist(),
            }
        );

        if (!result?.isConfirmed) return;
        if (window.alertaSistema.enAracodito?.()) return;
        if (result.value) window.alertaSistema('Credenciales guardadas', result.value, 'success');
    };

    const borrarCampo = async (key) => {
        if (borrandoCampo.value || !props.canManage) return;

        const label = mpInputs.find((input) => input.key === key)?.label || key;

        const persist = () => new Promise((resolve, reject) => {
            borrandoCampo.value = key;
            router.post(
                route('treasury_configuration_mercadopago_update'),
                { clear: [key] },
                {
                    preserveScroll: true,
                    onSuccess: (page) => {
                        borrandoCampo.value = '';
                        const flash = page?.props?.flash || {};
                        if (flash.error) {
                            reject(new Error(flash.error));
                            return;
                        }
                        resolve(flash.success || 'Credencial eliminada.');
                    },
                    onError: () => {
                        borrandoCampo.value = '';
                        reject(new Error('No se pudo borrar la credencial.'));
                    },
                }
            );
        });

        const result = await window.alertaSistema(
            'Quitar credencial',
            `Se borrará el valor guardado de «${label}». Si tenía respaldo en el .env, se usará ese. ¿Continuar?`,
            'warning',
            {
                duration: 0,
                showCancelButton: true,
                confirmButtonText: 'Sí, quitar',
                cancelButtonText: 'Cancelar',
                loadingText: 'Quitando credencial...',
                successMessage: 'Credencial eliminada.',
                errorMessage: 'No se pudo quitar la credencial.',
                showLoaderOnConfirm: true,
                onConfirm: async () => ({ message: await persist(), type: 'success' }),
                preConfirm: () => persist(),
            }
        );

        if (!result?.isConfirmed) return;
        if (window.alertaSistema.enAracodito?.()) return;
        if (result.value) window.alertaSistema('Credencial eliminada', result.value, 'success');
    };

    const guardar = async () => {
        const resultado = await window.alertaSistema(
            'Guardar configuración de Tesorería',
            desactivando.value
                ? 'Vas a DESACTIVAR Tesorería: nadie podrá entrar a sus pantallas hasta que la actives de nuevo. ¿Continuar?'
                : 'Vas a fijar la puesta en marcha del módulo. La fecha de inicio marca el corte: lo anterior no se toma en cuenta. ¿Continuar?',
            'warning',
            {
                duration: 0,
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar',
            }
        );

        if (!resultado?.isConfirmed) return;

        form.post(route('treasury_configuration_update'), {
            preserveScroll: true,
            onSuccess: (page) => {
                const flash = page?.props?.flash || {};
                if (flash.error) window.alertaSistema('No se guardó', flash.error, 'error');
                else if (flash.success) window.alertaSistema('Configuración guardada', flash.success, 'success');
                form.password = '';
            },
            onError: () => window.alertaSistema('Revisa el formulario', 'La contraseña es obligatoria y la fecha debe ser válida.', 'warning'),
        });
    };
</script>

<template>
    <AppLayout title="Configuración de Tesorería">
        <Head title="Tesorería · Configuración">
            <meta name="aracodito-view" content="new" />
        </Head>
        <Navigation>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><span>Tesorería</span></li>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2"><span>Configuración</span></li>
        </Navigation>

        <div class="mt-5 space-y-5">
            <!-- Operación crítica -->
            <div class="panel border-l-4 border-danger p-5">
                <div class="flex items-start gap-3">
                    <font-awesome-icon :icon="faLock" class="mt-1 text-danger" />
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Configuración crítica</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            Activar o desactivar Tesorería y fijar su fecha de inicio cambia lo que ve toda la empresa.
                            Cada cambio pide tu contraseña y queda en la auditoría del módulo.
                        </p>
                    </div>
                    <button type="button" class="btn btn-outline-primary whitespace-nowrap" @click="ayuda">
                        <font-awesome-icon :icon="faCircleInfo" class="mr-1" /> ¿Cómo funciona?
                    </button>
                </div>
            </div>

            <!-- Estado actual -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Estado del módulo</p>
                    <p class="mt-2 text-2xl font-bold" :class="settings.enabled ? 'text-success' : 'text-danger'">
                        {{ settings.enabled ? 'Activa' : 'Desactivada' }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Apagada, ninguna pantalla responde</p>
                </div>
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Fecha de inicio</p>
                    <p class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ fecha(settings.starts_on) }}</p>
                    <p class="mt-1 text-xs text-gray-500">Lo anterior no cuenta para saldos ni reportes</p>
                </div>
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Último cambio</p>
                    <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ settings.updated_at || '—' }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ settings.updated_by || 'Sin registro' }}</p>
                </div>
                <div class="panel p-5">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Cambios auditados</p>
                    <p class="mt-2 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ history.length }}</p>
                    <p class="mt-1 text-xs text-gray-500">Registro inmutable con usuario e IP</p>
                </div>
            </div>

            <div v-if="!settings.enabled" class="panel border-l-4 border-warning p-4 text-sm text-warning">
                <font-awesome-icon :icon="faTriangleExclamation" class="mr-1" />
                Tesorería está apagada: sus pantallas responden 403 hasta que la actives aquí.
            </div>

            <!-- Formulario -->
            <div class="panel p-5">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Puesta en marcha</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    El corte aplica a saldos, proyecciones y reportes. Los movimientos anteriores se conservan, pero no se suman.
                </p>

                <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-3">
                    <div>
                        <InputLabel value="Módulo de Tesorería" class="mb-1.5" />
                        <label class="flex items-center gap-2 text-sm">
                            <input v-model="form.enabled" type="checkbox" class="form-checkbox rounded" />
                            <span>{{ form.enabled ? 'Activo' : 'Desactivado' }}</span>
                        </label>
                        <InputError :message="form.errors.enabled" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel value="Fecha de inicio" class="mb-1.5" />
                        <input v-model="form.starts_on" type="date" class="form-input w-full" />
                        <p class="mt-1 text-xs text-gray-500">
                            Desde aquí cuenta Tesorería. Déjala vacía para no aplicar corte.
                        </p>
                        <InputError :message="form.errors.starts_on" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel value="Tu contraseña *" class="mb-1.5" />
                        <input v-model="form.password" type="password" class="form-input w-full" autocomplete="current-password" />
                        <p class="mt-1 text-xs text-gray-500">Obligatoria para guardar; el cambio se audita.</p>
                        <InputError :message="form.errors.password" class="mt-2" />
                    </div>
                </div>

                <!-- Alcance exacto del corte -->
                <div class="mt-5 rounded-lg border border-info/40 bg-info/5 p-3 text-xs leading-relaxed text-gray-600 dark:text-gray-300">
                    <p class="font-semibold text-gray-700 dark:text-gray-100">Qué corta y qué no la fecha de inicio</p>
                    <ul class="mt-1 list-disc space-y-1 pl-5">
                        <li>Corta saldos, libro de movimientos, reportes, previsión, detracción e IGV.</li>
                        <li>No filtra conciliaciones ni periodos ya cerrados: son actas contables y se conservan.</li>
                        <li>No borra la auditoría: el historial de operaciones queda íntegro.</li>
                        <li>
                            El saldo inicial de cada cuenta sigue sumando. Para arrancar en cero, déjalo en 0
                            o en el saldo real que tenía la cuenta a esa fecha.
                        </li>
                    </ul>
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="max-w-xl text-xs text-gray-500 dark:text-gray-400">
                        Al desactivar, las alertas del módulo dejan de mostrarse y las pantallas no responden.
                        Los datos, la auditoría y la cuenta de detracción se conservan.
                    </p>
                    <PrimaryButton :disabled="!canManage || form.processing" @click="guardar">
                        Guardar configuración
                    </PrimaryButton>
                </div>
            </div>

            <!-- MercadoPago: credenciales y webhook de pagos -->
            <div class="panel p-5">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex items-start gap-3">
                        <font-awesome-icon :icon="faKey" class="mt-1 text-primary" />
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">MercadoPago · Pagos de negociaciones y carrito</h2>
                            <p class="mt-1 max-w-3xl text-sm text-gray-500 dark:text-gray-400">
                                Credenciales que usan el cobro con tarjeta y el webhook que informa cuánto llegó,
                                la comisión, el IGV y los cursos pagados. Se guardan en la integración MercadoPago de IntegrationHub.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-md px-2.5 py-1 text-xs font-medium"
                            :class="mercadopago.can_charge ? 'bg-success/10 text-success' : 'bg-warning/10 text-warning'"
                        >
                            <font-awesome-icon :icon="mercadopago.can_charge ? faCircleCheck : faTriangleExclamation" class="mr-1" />
                            {{ mercadopago.can_charge ? 'Cobro listo' : 'Cobro sin configurar' }}
                        </span>
                        <span
                            class="rounded-md px-2.5 py-1 text-xs font-medium"
                            :class="mercadopago.webhook_configured ? 'bg-success/10 text-success' : 'bg-warning/10 text-warning'"
                        >
                            {{ mercadopago.webhook_configured ? 'Webhook listo' : 'Webhook sin configurar' }}
                        </span>
                        <a
                            v-if="mercadopago.integration_edit_url"
                            :href="mercadopago.integration_edit_url"
                            class="btn btn-sm btn-outline-primary"
                        >
                            Ver integración
                            <font-awesome-icon :icon="faArrowUpRightFromSquare" class="ml-1" />
                        </a>
                    </div>
                </div>

                <div v-if="!mercadopago.webhook_configured" class="mt-4 rounded-lg border border-warning/40 bg-warning/5 p-3 text-sm text-gray-700 dark:text-gray-200">
                    <font-awesome-icon :icon="faTriangleExclamation" class="mr-1 text-warning" />
                    Falta la clave secreta del webhook: MercadoPago enviará los avisos pero se rechazarán hasta configurarla.
                </div>
                <div v-if="!mercadopago.can_charge" class="mt-3 rounded-lg border border-warning/40 bg-warning/5 p-3 text-sm text-gray-700 dark:text-gray-200">
                    <font-awesome-icon :icon="faTriangleExclamation" class="mr-1 text-warning" />
                    Faltan Public Key o Access Token: los cobros con MercadoPago no se podrán iniciar.
                </div>

                <!-- URL del webhook -->
                <div class="mt-5 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <InputLabel value="URL del webhook (cópiala en MercadoPago)" class="mb-2" />
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <code class="form-input flex-1 break-all font-mono text-xs">{{ mercadopago.webhook_url }}</code>
                        <button type="button" class="btn btn-outline-primary whitespace-nowrap" @click="copiarWebhook">
                            <font-awesome-icon :icon="urlCopiada ? faCheck : faCopy" class="mr-1" />
                            {{ urlCopiada ? 'Copiada' : 'Copiar URL' }}
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        En MercadoPago: tu aplicación → Webhooks → Configurar notificaciones → pega esta URL →
                        marca el evento <strong>Pagos</strong> → Guardar. MercadoPago enviará cada pago a esta dirección.
                    </p>
                </div>

                <!-- Campos -->
                <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div v-for="input in mpInputs" :key="input.key">
                        <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                            <InputLabel :value="input.label + (input.required ? ' *' : '')" />
                            <span
                                v-if="mpField(input.key).configured"
                                class="rounded-md bg-success/10 px-2 py-0.5 text-[11px] font-medium text-success"
                            >
                                Configurado<span v-if="mpField(input.key).source === 'env'"> (.env)</span>
                            </span>
                            <span
                                v-else
                                class="rounded-md bg-warning/10 px-2 py-0.5 text-[11px] font-medium text-warning"
                            >
                                Falta configurar
                            </span>
                        </div>
                        <input
                            v-model="mpForm[input.key]"
                            :type="input.secret ? 'password' : 'text'"
                            class="form-input w-full"
                            :placeholder="mpField(input.key).masked || input.placeholder"
                            autocomplete="off"
                            spellcheck="false"
                        />
                        <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">{{ input.help }}</p>
                        <InputError :message="mpForm.errors[input.key]" class="mt-1" />
                        <button
                            v-if="mpField(input.key).configured && mpField(input.key).source === 'integrationhub'"
                            type="button"
                            class="mt-1 text-xs font-medium text-danger hover:underline disabled:opacity-50"
                            :disabled="borrandoCampo === input.key || !canManage"
                            @click="borrarCampo(input.key)"
                        >
                            Quitar valor guardado
                        </button>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border border-info/40 bg-info/5 p-3 text-xs leading-relaxed text-gray-600 dark:text-gray-300">
                    <p class="font-semibold text-gray-700 dark:text-gray-100">Ayuda paso a paso para conseguir las credenciales</p>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>
                            Entra a
                            <a :href="mercadopago.panel_url" target="_blank" rel="noopener" class="font-medium text-primary underline">
                                MercadoPago Developers → Tus integraciones
                            </a>
                            e ingresa a tu aplicación.
                        </li>
                        <li>
                            En <strong>Credenciales de producción</strong> copia <strong>Public Key</strong> y
                            <strong>Access Token</strong>. Ambos deben ser de la misma cuenta. Para pruebas usa
                            <strong>Credenciales de prueba</strong>.
                        </li>
                        <li>
                            En <strong>Webhooks → Configurar notificaciones</strong> pega la URL de arriba, marca el evento
                            <strong>Pagos</strong> y guarda.
                        </li>
                        <li>
                            En esa misma pantalla de Webhooks copia la <strong>clave secreta</strong> y pégala arriba.
                            Si no la ves, usa la opción para generarla o regenerarla y copia la nueva.
                        </li>
                        <li>Guarda aquí y haz una compra de prueba o usa «Simular notificación» en MercadoPago para comprobar la conexión.</li>
                    </ol>
                    <p class="mt-2">
                        Los valores guardados no se muestran completos: verás solo los últimos caracteres. Deja un campo vacío
                        para conservar el valor actual. Cada cambio queda en la auditoría de Tesorería sin guardar los secretos.
                    </p>
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="max-w-xl text-xs text-gray-500 dark:text-gray-400">
                        Al guardar, el cobro de negociaciones, del carrito y el webhook usan estas credenciales al instante.
                    </p>
                    <PrimaryButton :disabled="!canManage || mpForm.processing" @click="guardarMercadoPago">
                        Guardar credenciales de MercadoPago
                    </PrimaryButton>
                </div>
            </div>

            <!-- Reenvío del webhook de MercadoPago a otro sistema -->
            <div class="panel p-5">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex items-start gap-3">
                        <font-awesome-icon :icon="faArrowUpRightFromSquare" class="mt-1 text-primary" />
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Reenvío del webhook de MercadoPago a otro sistema</h2>
                            <p class="mt-1 max-w-3xl text-sm text-gray-500 dark:text-gray-400">
                                URL de otro sistema que recibirá los datos del webhook de MercadoPago, más el nombre de la
                                persona que pagó y el curso o cursos pagados. Solo funciona con todos los datos anteriores completos.
                            </p>
                        </div>
                    </div>
                    <span
                        class="rounded-md px-2.5 py-1 text-xs font-medium h-fit"
                        :class="forwardActive ? 'bg-success/10 text-success' : 'bg-warning/10 text-warning'"
                    >
                        <font-awesome-icon :icon="forwardActive ? faCircleCheck : faTriangleExclamation" class="mr-1" />
                        {{ forwardActive ? 'Reenvío activo' : 'Reenvío inactivo' }}
                    </span>
                </div>

                <div v-if="!forwardBaseReady" class="mt-4 rounded-lg border border-warning/40 bg-warning/5 p-3 text-sm text-gray-700 dark:text-gray-200">
                    <font-awesome-icon :icon="faTriangleExclamation" class="mr-1 text-warning" />
                    Faltan datos de MercadoPago (Public Key, Access Token o clave secreta del webhook). Completa y guarda primero esos datos para poder configurar el reenvío.
                </div>
                <div v-else-if="!forwardActive" class="mt-4 rounded-lg border border-info/40 bg-info/5 p-3 text-sm text-gray-700 dark:text-gray-200">
                    <font-awesome-icon :icon="faCircleInfo" class="mr-1 text-info" />
                    Falta la URL de destino: el reenvío se activa al guardarla.
                </div>

                <div class="mt-5">
                    <InputLabel value="URL del webhook de destino *" class="mb-1.5" />
                    <input
                        v-model="fwForm.webhook_url"
                        type="url"
                        class="form-input w-full"
                        placeholder="https://tu-sistema.com/webhook/mercadopago"
                        autocomplete="off"
                        spellcheck="false"
                        :disabled="!canManage || !forwardBaseReady || fwForm.processing"
                    />
                    <InputError :message="fwForm.errors.webhook_url" class="mt-1" />
                    <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                        Se envía un POST en JSON con <code>webhook</code> (datos recibidos de MercadoPago),
                        <code>pago</code> (monto, comisión, IGV, neto y estado), <code>persona</code> (nombre, correo,
                        documento y teléfono) y <code>cursos</code> (id y nombre de cada curso). El campo
                        <code>evento_id</code> permite a tu sistema evitar duplicados si MercadoPago reintenta el aviso.
                    </p>
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="max-w-xl text-xs text-gray-500 dark:text-gray-400">
                        El envío ocurre en el mismo momento en que llega el webhook de MercadoPago. Si tu sistema no responde, se anota en el log y no afecta el registro del pago ni de Tesorería.
                    </p>
                    <PrimaryButton :disabled="!canManage || !forwardBaseReady || !fwForm.webhook_url || fwForm.processing" @click="guardarForward">
                        Guardar webhook de destino
                    </PrimaryButton>
                </div>
            </div>

            <!-- Historial -->
            <div class="panel overflow-hidden p-0">
                <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Historial de la configuración</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Quién cambió qué, cuándo y desde qué IP</p>
                </div>
                <div class="table-responsive max-h-[420px] overflow-y-auto">
                    <table class="min-w-full">
                        <thead class="sticky top-0 bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th>Antes</th>
                                <th>Después</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in history" :key="row.id">
                                <td class="whitespace-nowrap text-sm">{{ row.created_at }}</td>
                                <td class="text-sm">{{ row.user || 'Sistema' }}</td>
                                <td class="text-sm text-gray-500">
                                    {{ row.old?.enabled ? 'Activa' : 'Apagada' }} · {{ fecha(row.old?.starts_on) }}
                                </td>
                                <td class="text-sm font-medium">
                                    {{ row.new?.enabled ? 'Activa' : 'Apagada' }} · {{ fecha(row.new?.starts_on) }}
                                </td>
                            </tr>
                            <tr v-if="history.length === 0">
                                <td colspan="4" class="py-8 text-center text-sm text-gray-500">Todavía no hay cambios registrados.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
