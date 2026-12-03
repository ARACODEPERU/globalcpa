<?php $__env->startSection('title', ' - Capacitación In Company'); ?>

<?php $__env->startSection('etiquetasmeta'); ?>
    <?php if (isset($component)) { $__componentOriginal42da61123f891e63201d7be28f403427 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42da61123f891e63201d7be28f403427 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seo','data' => ['title' => 'Capacitación In Company - CPA Academy','description' => 'Programas de capacitación corporativa a la medida de tu equipo: tributación, NIIF, auditoría, IA y automatización contable, con casos reales de tu empresa.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Capacitación In Company - CPA Academy','description' => 'Programas de capacitación corporativa a la medida de tu equipo: tributación, NIIF, auditoría, IA y automatización contable, con casos reales de tu empresa.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal42da61123f891e63201d7be28f403427)): ?>
<?php $attributes = $__attributesOriginal42da61123f891e63201d7be28f403427; ?>
<?php unset($__attributesOriginal42da61123f891e63201d7be28f403427); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal42da61123f891e63201d7be28f403427)): ?>
<?php $component = $__componentOriginal42da61123f891e63201d7be28f403427; ?>
<?php unset($__componentOriginal42da61123f891e63201d7be28f403427); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,500;1,700&display=swap">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<style>
    /* =========================================
       CAPACITACIÓN IN COMPANY
       Solo la portada por ahora; el resto de secciones se irán agregando.
       Todo va prefijado con .incx para no chocar con el tema (Bootstrap).
       ========================================= */
    .incx {
        font-family: 'Montserrat', 'Poppins', Arial, sans-serif;
        color: #15152E;
        padding: 22px 4px 46px;
    }
    .incx *,
    .incx *::before,
    .incx *::after { box-sizing: border-box; }
    .incx h1 { margin: 0; line-height: 1.08; font-weight: 900; letter-spacing: -0.01em; overflow-wrap: break-word; }
    .incx p { margin: 0; }
    .incx-wrap { max-width: 1160px; margin: 0 auto; }

    /* Portada */
    .incx-hero {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        background-color: #c7121b;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
        background-size: 62px 62px;
        color: #FFFFFF;
        padding: 40px;
    }
    .incx-hero-in {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
        gap: 36px;
        align-items: center;
    }
    .incx-badges {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .incx-badge {
        display: inline-block;
        background: #FFFFFF;
        color: #1d1d1b;
        font-size: 9.5px;
        font-weight: 700;
        line-height: 1;
        padding: 5px 10px;
        border-radius: 30px;
    }
    .incx-stars {
        color: #FFFFFF;
        font-size: 15px;
        letter-spacing: 2px;
        line-height: 1;
    }
    .incx-hero h1 {
        font-size: clamp(28px, 3.9vw, 45px);
        margin-top: 18px;
        max-width: 610px;
        color: #FFFFFF;
        line-height: 1.1;
    }
    .incx-hero h1 em { font-style: normal; color: #FFFFFF; }
    .incx-note {
        list-style: none;
        margin: 22px 0 0;
        padding: 0;
        display: grid;
        gap: 8px;
    }
    .incx-note li {
        position: relative;
        padding-left: 20px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.5;
        color: #FFFFFF;
    }
    .incx-note li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 4px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #FFFFFF;
    }
    .incx-note li::after {
        content: "";
        position: absolute;
        left: 4.5px;
        top: 7px;
        width: 2px;
        height: 4px;
        background: #c7121b;
        border-radius: 1px;
    }
    .incx-media {
        position: relative;
        overflow: hidden;
        border-radius: 190px 190px 10px 10px;
        background: #101010;
        aspect-ratio: 1.15 / 1;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.25);
    }
    .incx-media::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(90% 80% at 50% 100%, rgba(199, 18, 27, 0.55), transparent 72%);
    }
    .incx-media img {
        position: relative;
        z-index: 1;
        height: 96%;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        object-position: bottom center;
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.35));
    }

    /* Encabezados de sección */
    .incx-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #FDEBEC;
        color: #c7121b;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.02em;
        line-height: 1;
        padding: 6px 12px;
        border-radius: 30px;
    }
    .incx-tag svg { width: 10px; height: 10px; }
    .incx-head { text-align: center; }
    .incx-head h2 {
        font-size: clamp(23px, 2.9vw, 33px);
        font-weight: 900;
        line-height: 1.22;
        letter-spacing: -0.01em;
        margin: 14px auto 0;
        max-width: 930px;
        color: #1d1d1b;
    }
    .incx-head h2 em { font-style: normal; color: #c7121b; }
    .incx-head p {
        margin: 12px auto 0;
        max-width: 900px;
        font-size: 11.5px;
        line-height: 1.75;
        color: #8b8f9a;
    }

    /* Diseñamos el programa */
    .incx-design {
        background: #FFFFFF;
        border: 1px solid #ECECEF;
        border-radius: 14px;
        margin-top: 20px;
        padding: 34px 30px 40px;
    }
    .incx-design-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 46px;
        max-width: 640px;
        margin: 38px auto 0;
    }
    .incx-feat {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    .incx-feat-icon {
        flex: 0 0 auto;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #FBE7EC;
        color: #E0407A;
    }
    .incx-feat-icon--blue { background: #E4F4F9; color: #2BA9CE; }
    .incx-feat-icon svg { width: 18px; height: 18px; }
    .incx-feat h3 {
        margin: 0;
        font-size: 10.5px;
        font-weight: 800;
        color: #1d1d1b;
        line-height: 1.35;
    }
    .incx-feat p {
        margin: 4px 0 0;
        max-width: 190px;
        font-size: 10px;
        line-height: 1.6;
        color: #8b8f9a;
    }

    /* El reto de tu área */
    .incx-reto {
        position: relative;
        overflow: hidden;
        margin-top: 20px;
        border-radius: 14px;
        background-color: #161616;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
        background-size: 74px 74px;
        padding: 26px 30px 34px;
        color: #FFFFFF;
    }
    .incx-reto .incx-tag { background: #FFFFFF; }
    .incx-reto .incx-head h2 { color: #FFFFFF; max-width: 940px; }
    .incx-reto .incx-head p { color: #B9BBC4; max-width: 720px; font-size: 12.5px; }
    .incx-reto-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 19px;
        margin-top: 30px;
        max-width: 1050px;
        margin-left: auto;
        margin-right: auto;
    }
    .incx-pain {
        position: relative;
        background: #1C1C1C;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        padding: 26px 18px 32px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 258px;
    }
    .incx-pain::before,
    .incx-pain::after {
        content: "";
        position: absolute;
        height: 2px;
        width: 40%;
        background: #ED1B26;
    }
    .incx-pain::before { top: -1px; left: -1px; border-radius: 10px 0 0 0; }
    .incx-pain::after { bottom: -1px; right: -1px; border-radius: 0 0 10px 0; }
    .incx-pain-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        color: #EE1F2A;
        margin-bottom: 14px;
    }
    .incx-pain-icon svg { width: 44px; height: 44px; }
    .incx-pain h3 {
        margin: 0;
        max-width: 170px;
        font-size: 15px;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.35;
    }
    .incx-pain p {
        margin: 10px auto 0;
        max-width: 270px;
        font-size: 12px;
        line-height: 1.65;
        color: #B9BBC4;
    }

    @media (max-width: 991px) {
        .incx-hero { padding: 28px 22px 30px; border-radius: 16px; }
        .incx-hero-in { grid-template-columns: 1fr; gap: 24px; }
        .incx-media { max-width: 380px; margin: 0 auto; width: 100%; }
        .incx-design { padding: 28px 20px 26px; }
        .incx-design-grid { grid-template-columns: 1fr; gap: 20px; }
        .incx-reto { padding: 28px 20px; }
        .incx-reto-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- tap on top starts-->
<div class="tap-top"><i data-feather="chevrons-up"></i></div>
<!-- tap on tap ends-->

<!-- page-wrapper Start-->
<div class="page-wrapper" id="pageWrapper">
    <!-- Page Header Start-->
    <?php if (isset($component)) { $__componentOriginal2a2e454b2e62574a80c8110e5f128b60 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2a2e454b2e62574a80c8110e5f128b60 = $attributes; } ?>
<?php $component = App\View\Components\Header::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Header::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2a2e454b2e62574a80c8110e5f128b60)): ?>
<?php $attributes = $__attributesOriginal2a2e454b2e62574a80c8110e5f128b60; ?>
<?php unset($__attributesOriginal2a2e454b2e62574a80c8110e5f128b60); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2a2e454b2e62574a80c8110e5f128b60)): ?>
<?php $component = $__componentOriginal2a2e454b2e62574a80c8110e5f128b60; ?>
<?php unset($__componentOriginal2a2e454b2e62574a80c8110e5f128b60); ?>
<?php endif; ?>
    <!-- Page Header Ends-->
    <!-- Page Body Start-->
    <div class="page-body-wrapper">
        <!-- Page Sidebar Start-->
        <?php if (isset($component)) { $__componentOriginald31f0a1d6e85408eecaaa9471b609820 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald31f0a1d6e85408eecaaa9471b609820 = $attributes; } ?>
<?php $component = App\View\Components\Sidebar::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Sidebar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald31f0a1d6e85408eecaaa9471b609820)): ?>
<?php $attributes = $__attributesOriginald31f0a1d6e85408eecaaa9471b609820; ?>
<?php unset($__attributesOriginald31f0a1d6e85408eecaaa9471b609820); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald31f0a1d6e85408eecaaa9471b609820)): ?>
<?php $component = $__componentOriginald31f0a1d6e85408eecaaa9471b609820; ?>
<?php unset($__componentOriginald31f0a1d6e85408eecaaa9471b609820); ?>
<?php endif; ?>
        <!-- Page Sidebar Ends-->
        <div class="page-body">
            <div class="container-fluid pt-4">
                <div class="incx">
                    <section class="incx-hero" id="inicio">
                        <div class="incx-wrap incx-hero-in">
                            <div>
                                <div class="incx-badges">
                                    <span class="incx-badge">In company</span>
                                    <span class="incx-stars" aria-label="5 de 5">★★★★★</span>
                                </div>
                                <h1>Capacitación in company<br>para tu área contable y<br><em>financiera</em></h1>
                                <ul class="incx-note">
                                    <li>Presencial en Lima o virtual en Perú y Latinoamérica · sin mínimo de participantes</li>
                                    <li>Español</li>
                                </ul>
                            </div>
                            <div class="incx-media">
                                <img src="<?php echo e(asset('themes/webpage/images/equipo-solucion.png')); ?>"
                                    alt="Equipo contable y financiero capacitado por CPA Academy">
                            </div>
                        </div>
                    </section>

                    <!-- Diseñamos el programa -->
                    <section class="incx-design">
                        <div class="incx-head">
                            <span class="incx-tag">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 3 2 8l10 5 10-5-10-5Zm-8 8.5V16c0 1.7 3.6 3 8 3s8-1.3 8-3v-4.5l-8 4-8-4Z"/></svg>
                                Capacitación in company
                            </span>
                            <h2>Diseñamos el programa con los casos, las normas y los plazos de tu empresa</h2>
                            <p>
                                Lo dictan socios y gerentes en ejercicio, en vivo y en los horarios de tu
                                equipo. Si tu empresa ya es cliente de Global CPA, lo coordinamos con tu socio
                                a cargo.
                            </p>
                        </div>
                        <div class="incx-design-grid">
                            <div class="incx-feat">
                                <span class="incx-feat-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 4a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm0 2a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm10 8a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm0 2a1 1 0 1 1 0 2 1 1 0 0 1 0-2ZM18.3 4.3 5.3 17.3l1.4 1.4L19.7 5.7l-1.4-1.4Z"/></svg>
                                </span>
                                <div>
                                    <h3>A la medida de tu industria</h3>
                                    <p>Casos construidos con operaciones como las de tu empresa, no ejemplos genéricos</p>
                                </div>
                            </div>
                            <div class="incx-feat">
                                <span class="incx-feat-icon incx-feat-icon--blue">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-3.3 0-6 1.8-6 4v2h7.1a6 6 0 0 1 .6-3.1A11 11 0 0 0 9 13Zm7.5 0a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm0 2c-1 0-1.9.2-2.7.5A4.5 4.5 0 0 1 17 19.5V21h6v-2c0-2.2-2.9-4-6.5-4Z"/></svg>
                                </span>
                                <div>
                                    <h3>Control para la gerencia</h3>
                                    <p>Asistencia, evaluación de entrada y salida, e informe final por participante</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- El reto de tu área -->
                    <section class="incx-reto">
                        <div class="incx-head">
                            <span class="incx-tag">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v2h2v-2Zm0-7h-2v5h2v-5Z"/></svg>
                                El reto de tu área
                            </span>
                            <h2>La norma cambia más rápido que el calendario de cierre.</h2>
                            <p>Y cada desactualización se paga en observaciones de auditoría, contingencias tributarias o reprocesos.</p>
                        </div>
                        <div class="incx-reto-grid">
                            <article class="incx-pain">
                                <span class="incx-pain-icon">
                                    <svg viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><g stroke="#1C1C1C" stroke-width="2.5"><ellipse cx="24" cy="12" rx="17" ry="6.5"/><ellipse cx="24" cy="24" rx="17" ry="6.5"/><ellipse cx="24" cy="36" rx="17" ry="6.5"/></g></svg>
                                </span>
                                <h3>Cambios sin pausa</h3>
                                <p>NIIF 18 desde 2027, NIIF S1 y S2, y criterios de SUNAT y del Tribunal Fiscal que se mueven cada mes.</p>
                            </article>
                            <article class="incx-pain">
                                <span class="incx-pain-icon">
                                    <svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="19" fill="currentColor"/><path d="M17 27c1.5 2.6 4 4 7 4s5.5-1.4 7-4" fill="none" stroke="#161616" stroke-width="2.6" stroke-linecap="round"/><path d="M17.5 18.5h5M25.5 18.5h5" stroke="#161616" stroke-width="2.6" stroke-linecap="round"/></svg>
                                </span>
                                <h3>Equipos con niveles distintos</h3>
                                <p>Un analista que recién empieza y un jefe con quince años no necesitan la misma clase.</p>
                            </article>
                            <article class="incx-pain">
                                <span class="incx-pain-icon">
                                    <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="5" aria-hidden="true"><circle cx="24" cy="24" r="16"/><path d="M13 35 35 13" stroke-linecap="round"/></svg>
                                </span>
                                <h3>Poco tiempo para capacitarse</h3>
                                <p>Entre cierres, declaraciones y auditorías, un curso abierto rara vez encaja en la agenda de todo el equipo.</p>
                            </article>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.webpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\globalcpa\resources\views/pages/in-company.blade.php ENDPATH**/ ?>