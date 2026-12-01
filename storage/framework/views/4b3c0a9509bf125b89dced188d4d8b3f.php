<?php $__env->startSection('title', ' - Cursos'); ?>

<?php $__env->startSection('etiquetasmeta'); ?>
    <?php if (isset($component)) { $__componentOriginal42da61123f891e63201d7be28f403427 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42da61123f891e63201d7be28f403427 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seo','data' => ['title' => 'Cursos y Programas de Especialización - CPA Academy','description' => 'Explora los cursos y programas de especialización de CPA Academy en NIIF, auditoría, finanzas, tributación y costos. Modalidad presencial y online con respaldo ACCA.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Cursos y Programas de Especialización - CPA Academy','description' => 'Explora los cursos y programas de especialización de CPA Academy en NIIF, auditoría, finanzas, tributación y costos. Modalidad presencial y online con respaldo ACCA.']); ?>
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

<?php $__env->startSection('content'); ?>

    <style>
        /* =========================================
                   HERO DE CURSOS (estilo institucional del sitio)
                   ========================================= */
        .crs-hero {
            background: #e30613;
            border-radius: 0;
            border: 0;
            overflow: hidden;
            position: relative;
            padding: 30px 45px 45px;
        }

        /* Retícula de líneas finas sobre el rojo */
        .crs-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(0, 0, 0, 0.07) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 0, 0, 0.07) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        .crs-hero>div {
            position: relative;
            z-index: 1;
        }

        .crs-hero-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
        }

        .crs-hero-breadcrumb a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
        }

        .crs-hero-breadcrumb a:hover {
            color: #ffffff;
        }

        .crs-hero-breadcrumb .crs-breadcrumb-current {
            color: #ffffff;
        }

        .crs-hero-breadcrumb .crs-breadcrumb-sep {
            font-size: 7px;
            opacity: 0.7;
        }

        .crs-hero-title {
            color: #ffffff;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.5px;
            margin: 0 0 16px;
            max-width: 640px;
        }

        .crs-hero-title .crs-hero-title-dark {
            color: #1d1d1b;
        }

        .crs-hero-text {
            color: rgba(255, 255, 255, 0.92);
            font-size: 1rem;
            line-height: 1.55;
            max-width: 540px;
            margin-bottom: 22px;
        }

        .crs-hero-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            max-width: 470px;
            margin-bottom: 22px;
        }

        .crs-hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
        }

        .crs-hero-tag i {
            color: #1d1d1b;
            font-size: 11px;
        }

        .crs-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 50px;
            background: #ffffff;
            color: #1d1d1b;
            font-size: 13px;
            font-weight: 600;
            border: 0;
            text-decoration: none;
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .crs-hero-btn:hover {
            transform: translateY(-2px);
            background: #f3f3f3;
            color: #1d1d1b;
        }

        /* El contenedor del contenido trae 35px de padding a los lados */
        .crs-hero-bleed {
            width: calc(100% + 70px) !important;
            margin-left: -35px;
            margin-right: -35px;
        }

        @media (max-width: 767.98px) {
            .crs-hero {
                padding: 24px 20px 30px;
            }
        }
    </style>

    
    <?php if(!empty($coursesSchema)): ?>
        <script type="application/ld+json">
            <?php echo json_encode($coursesSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

        </script>
    <?php endif; ?>

    <!-- Loader starts-->
    <!-- Loader ends-->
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
                <div class="container-fluid"></div>
                <div class="container-fluid px-0 mt-4 crs-hero-bleed">
                    <div class="crs-hero mb-4" data-aos="fade-in">
                        <div>
                            <nav class="crs-hero-breadcrumb" aria-label="breadcrumb">
                                <a href="<?php echo e(route('index_main')); ?>">
                                    <i class="fa fa-home" aria-hidden="true"></i> Inicio
                                </a>
                                <span class="crs-breadcrumb-sep">&#9656;</span>
                                <span class="crs-breadcrumb-current" aria-current="page">Cursos</span>
                            </nav>

                            <h1 class="crs-hero-title">
                                Cursos para profesionales que quieren
                                <span class="crs-hero-title-dark">subir de nivel</span>
                            </h1>

                            <p class="crs-hero-text">
                                El curso para tu próximo cierre, fiscalización o ascenso. En vivo, grabado y con
                                certificado verificable.
                            </p>

                            <div class="crs-hero-tags">
                                <span class="crs-hero-tag">
                                    <i class="fa fa-video-camera" aria-hidden="true"></i>
                                    Clases en vivo y grabadas
                                </span>
                                <span class="crs-hero-tag">
                                    <i class="fa fa-user-tie" aria-hidden="true"></i>
                                    Docentes en ejercicio
                                </span>
                                <span class="crs-hero-tag">
                                    <i class="fa fa-qrcode" aria-hidden="true"></i>
                                    Diploma verificable con QR
                                </span>
                            </div>

                            <button type="button" class="crs-hero-btn"
                                onclick="document.querySelector('.dashboard_default').scrollIntoView({ behavior: 'smooth', block: 'start' });">
                                Ver programas <i class="fa fa-arrow-down" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Container-fluid starts-->
                <div class="container-fluid dashboard_default">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card height-equal" style="min-height: 310.797px; background: none;">
                                <div class="card-body">
                                    <ul class="nav nav-pills nav-primary" id="pills-tab" role="tablist">

                                        <li class="nav-item" role="presentation">
                                            <a class="f-w-600 nav-link active" id="todos-tab" data-bs-toggle="pill"
                                                onclick="show_paginator()" href="#todos" role="tab"
                                                aria-controls="todos" aria-selected="false" tabindex="-1">Todos
                                            </a>
                                        </li>
                                        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="nav-item" role="presentation">
                                                <a class="f-w-600 nav-link "
                                                    onclick="unhidden('<?php echo e(str_replace(' ', '', $type)); ?>')"
                                                    id="<?php echo e(str_replace(' ', '', $type)); ?>-tab" data-bs-toggle="pill"
                                                    href="#<?php echo e(str_replace(' ', '', $type)); ?>" role="tab"
                                                    aria-controls="<?php echo e(str_replace(' ', '', $type)); ?>" aria-selected="true">
                                                    <?php echo e($type); ?>

                                                </a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="todos" role="tabpanel"
                                            aria-labelledby="todos-tab">

                                            <?php
                                                $xx = count($courses);
                                                $yy = $xx / $p; //$p paginacion
                                                $yy = ceil($yy);
                                            ?>


                                            <br>
                                            <?php for($i = 0; $i < $yy; $i++): ?>
                                                <div class="row widget-grid page-group page-<?php echo e($i + 1); ?>"
                                                    id="course-list" style="display: <?php echo e($i + 1 == 1 ? '' : 'none'); ?>;">

                                                    <?php $__currentLoopData = $courses->skip($p * $i)->take($p); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php
                                                            $courseUrl =
                                                                filled($item->course?->landing?->url_slug) &&
                                                                ($item->course?->landing?->is_published ?? false)
                                                                    ? route(
                                                                        'course_url_slug',
                                                                        $item->course->landing->url_slug,
                                                                    )
                                                                    : route('web_course_description', $item->id);
                                                        ?>
                                                        <div class="col-xl-4 col-md-6 col-sm-12 box-col-4">
                                                            <div class="card weekend-card">
                                                                <div class="card-body">
                                                                    <a href="<?php echo e($courseUrl); ?>">
                                                                        <?php if($item->course?->image): ?>
                                                                            <img loading="lazy" decoding="async" class="w-100 mb-3"
                                                                                src="<?php echo e(asset('storage/' . $item->course->image)); ?>"
                                                                                alt="<?php echo e($item->name); ?>">
                                                                        <?php endif; ?>
                                                                    </a>
                                                                    <br>
                                                                    <span
                                                                        style="color: #e30613;"><?php echo e($item->additional); ?></span>
                                                                    <br>
                                                                    <a href="<?php echo e($courseUrl); ?>"
                                                                        style="text-decoration: none;">
                                                                        <h4 style=" height: 30px;">
                                                                            <?php echo e($item->name); ?></h4>
                                                                    </a>
                                                                    <br>
                                                                    <div class="card">
                                                                        <div class="">
                                                                            <div class="btn-showcase">
                                                                                <a href="<?php echo e($courseUrl); ?>">
                                                                                    <button
                                                                                        class="btn btn-pill btn-light btn-air-light btn-sm"
                                                                                        type="button"
                                                                                        data-bs-original-title="btn btn-pill btn-light btn-air-light btn-sm">
                                                                                        Leer Más
                                                                                    </button>
                                                                                </a>
                                                                                <a
                                                                                    onclick="agregarAlCarrito({ id: <?php echo e($item->id); ?>, nombre: '<?php echo e($item->name); ?>', precio: <?php echo e($item->price); ?> })">
                                                                                    <button
                                                                                        class="btn btn-pill btn-primary btn-air-primary btn-sm"
                                                                                        type="button"
                                                                                        data-bs-original-title="btn btn-pill btn-primary btn-air-primary btn-sm">
                                                                                        <i class="fa fa-cart-plus"
                                                                                            aria-hidden="true"
                                                                                            style="font-size: 18px;"></i>
                                                                                        &nbsp;
                                                                                        <?php echo e((float) $item->price <= 0 ? 'Gratis' : 'S/ ' . $item->price); ?>

                                                                                    </button>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            <?php endfor; ?>




                                        </div>


                                        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div hidden class="tab-pane fade show active"
                                                id="<?php echo e(str_replace(' ', '', $type)); ?>" role="tabpanel"
                                                aria-labelledby="<?php echo e(str_replace(' ', '', $type)); ?>-tab">
                                                <br>
                                                <div class="row widget-grid">
                                                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if(strtolower($item->additional) == strtolower($type)): ?>
                                                            <?php
                                                                $courseUrl =
                                                                    filled($item->course?->landing?->url_slug) &&
                                                                    ($item->course?->landing?->is_published ?? false)
                                                                        ? route(
                                                                            'course_url_slug',
                                                                            $item->course->landing->url_slug,
                                                                        )
                                                                        : route('web_course_description', $item->id);
                                                            ?>
                                                            <div class="col-xl-4 col-md-6 col-sm-12 box-col-4">
                                                                <div class="card weekend-card">
                                                                    <div class="card-body">
                                                                        <a href="<?php echo e($courseUrl); ?>">
                                                                            <?php if($item->course?->image): ?>
                                                                                
                                                                                <img loading="lazy" decoding="async" class="w-100 mb-3"
                                                                                    src="<?php echo e(asset('storage/' . $item->course->image)); ?>"
                                                                                    alt="<?php echo e($item->name); ?>">
                                                                            <?php else: ?>
                                                                                
                                                                                <script>
                                                                                    console.warn("⚠️ Item sin imagen detectado (ID: <?php echo e($item->id ?? 'N/A'); ?>):", <?php echo json_encode($item, 15, 512) ?>);
                                                                                </script>
                                                                            <?php endif; ?>
                                                                        </a>
                                                                        <br>
                                                                        <span
                                                                            style="color: #e30613;"><?php echo e($item->additional); ?></span>
                                                                        <br>
                                                                        <a href="<?php echo e($courseUrl); ?>"
                                                                            style="text-decoration: none;">
                                                                            <h4 style=" height: 30px;">
                                                                                <?php echo e($item->name); ?></h4>
                                                                        </a>
                                                                        <br>
                                                                        <div class="card">
                                                                            <div class="">
                                                                                <div class="btn-showcase">
                                                                                    <a href="<?php echo e($courseUrl); ?>">
                                                                                        <button
                                                                                            class="btn btn-pill btn-light btn-air-light btn-sm"
                                                                                            type="button"
                                                                                            data-bs-original-title="btn btn-pill btn-light btn-air-light btn-sm">
                                                                                            Leer Más
                                                                                        </button>
                                                                                    </a>
                                                                                    <a
                                                                                        onclick="agregarAlCarrito({ id: <?php echo e($item->id); ?>, nombre: '<?php echo e($item->name); ?>', precio: <?php echo e($item->price); ?> })">
                                                                                        <button
                                                                                            class="btn btn-pill btn-primary btn-air-primary btn-sm"
                                                                                            type="button"
                                                                                            data-bs-original-title="btn btn-pill btn-primary btn-air-primary btn-sm">
                                                                                            <i class="fa fa-cart-plus"
                                                                                                aria-hidden="true"
                                                                                                style="font-size: 18px;"></i>
                                                                                            &nbsp;
                                                                                            <?php echo e((float) $item->price <= 0 ? 'Gratis' : 'S/ ' . $item->price); ?>

                                                                                        </button>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>

                                </div>




                                <div class="row" id="paginator">
                                    <div class="col-md-12">
                                        <div class="card-body pagination-container">
                                            <nav aria-label="...">
                                                <ul class="pagination pagination-success pagin-border-success">
                                                    <li class="page-item disabled" id="prev-page">
                                                        <a class="page-link" href="javascript:void(0)"
                                                            tabindex="-1">Previo</a>
                                                    </li>
                                                    <?php for($i = 0; $i < $yy; $i++): ?>
                                                        <li class="page-item">
                                                            <a class="pagination-link page-link"
                                                                data-page="<?php echo e($i + 1); ?>"><?php echo e($i + 1); ?></a>
                                                        </li>
                                                    <?php endfor; ?>
                                                    <li class="page-item" id="next-page">
                                                        <a class="page-link" href="javascript:void(0)">Siguiente</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- footer start-->
        <?php if (isset($component)) { $__componentOriginal99051027c5120c83a2f9a5ae7c4c3cfa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99051027c5120c83a2f9a5ae7c4c3cfa = $attributes; } ?>
<?php $component = App\View\Components\Footer::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Footer::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal99051027c5120c83a2f9a5ae7c4c3cfa)): ?>
<?php $attributes = $__attributesOriginal99051027c5120c83a2f9a5ae7c4c3cfa; ?>
<?php unset($__attributesOriginal99051027c5120c83a2f9a5ae7c4c3cfa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal99051027c5120c83a2f9a5ae7c4c3cfa)): ?>
<?php $component = $__componentOriginal99051027c5120c83a2f9a5ae7c4c3cfa; ?>
<?php unset($__componentOriginal99051027c5120c83a2f9a5ae7c4c3cfa); ?>
<?php endif; ?>
    </div>





    <script>
        // Código legacy del slider que no existe en esta página: deshabilitado para evitar errores
        // let currentIndex = 0;
        // const slides = document.querySelector('.slides');
        // const totalSlides = document.querySelectorAll('.slide').length;
        // function showNextSlide() { /* ... */ }
        // setInterval(showNextSlide, 3000);
    </script>


    <script>
        const headers = document.querySelectorAll('.accordion-header-aracode');
        headers.forEach(header => {
            header.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const isVisible = content.style.maxHeight;

                // Ocultar todos los contenidos y resetear iconos
                document.querySelectorAll('.accordion-content-aracode').forEach(item => {
                    item.style.maxHeight = null;
                    item.style.padding = '0';
                    item.setAttribute('aria-hidden', 'true');
                });
                headers.forEach(h => {
                    h.classList.remove('active');
                    h.querySelector('.accordion-icon-aracode').textContent =
                        '►'; // Restablecer icono
                    h.setAttribute('aria-expanded', 'false');
                });

                // Mostrar el contenido del header clicado
                if (!isVisible) {
                    content.style.maxHeight = content.scrollHeight + "px";
                    content.style.padding = '15px';
                    this.classList.add('active'); // Añadir clase activa al encabezado clicado
                    this.querySelector('.accordion-icon-aracode').textContent =
                        '▼'; // Cambiar icono al expandido
                    this.setAttribute('aria-expanded', 'true');
                    content.setAttribute('aria-hidden', 'false');
                }
            });
        });
    </script>
    <script>
        // window.onload = function() {
        //     // Espera 1 segundo para mejorar la experiencia de usuario
        //     setTimeout(function() {
        //         // Redirecciona a la misma URL con el fragmento #todos al final
        //         window.location.href = window.location.href.split('#')[0] + '#todos';
        //     }, 500);
        // };

        function unhidden(id) {
            // 1. Obtener el elemento por su ID
            const miElemento = document.getElementById(id);

            // 2. Eliminar el atributo 'hidden'
            miElemento.removeAttribute('hidden');
            document.getElementById('paginator').hidden = true;
        }

        function show_paginator() {
            document.getElementById('paginator').removeAttribute('hidden');
        }
    </script>

    <script>
        //codigo del paginador
        document.addEventListener('DOMContentLoaded', function() {
            // Selectores para todos los elementos necesarios
            const paginationLinks = document.querySelectorAll('.pagination-link');
            const prevPageBtn = document.getElementById('prev-page');
            const nextPageBtn = document.getElementById('next-page');
            const totalPages = paginationLinks.length;
            let currentPage = 1;

            // Función para mostrar la página correcta y actualizar los botones
            function updatePagination(newPage) {
                // Asegurarse de que la página no exceda los límites
                if (newPage < 1) {
                    newPage = 1;
                } else if (newPage > totalPages) {
                    newPage = totalPages;
                }
                currentPage = newPage;

                // Ocultar todas las páginas de contenido
                const allPages = document.querySelectorAll('.page-group');
                allPages.forEach(page => {
                    page.style.display = 'none';
                });

                // Mostrar la página seleccionada
                const selectedPage = document.querySelector(`.page-${currentPage}`);
                if (selectedPage) {
                    selectedPage.style.display = '';
                }

                // Actualizar el estado de los botones de números de página
                paginationLinks.forEach(pLink => {
                    pLink.parentElement.classList.remove('active');
                    if (parseInt(pLink.getAttribute('data-page')) === currentPage) {
                        pLink.parentElement.classList.add('active');
                    }
                });

                // Actualizar el estado de los botones "Previous" y "Next"
                if (currentPage === 1) {
                    prevPageBtn.classList.add('disabled');
                } else {
                    prevPageBtn.classList.remove('disabled');
                }

                if (currentPage === totalPages) {
                    nextPageBtn.classList.add('disabled');
                } else {
                    nextPageBtn.classList.remove('disabled');
                }
            }

            // Event Listeners para los botones de números de página
            paginationLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const pageNumber = parseInt(this.getAttribute('data-page'));
                    updatePagination(pageNumber);
                });
            });

            // Event Listener para el botón "Previous"
            prevPageBtn.addEventListener('click', function(event) {
                event.preventDefault();
                // Solo si el botón no está deshabilitado
                if (!this.classList.contains('disabled')) {
                    updatePagination(currentPage - 1);
                }
            });

            // Event Listener para el botón "Next"
            nextPageBtn.addEventListener('click', function(event) {
                event.preventDefault();
                // Solo si el botón no está deshabilitado
                if (!this.classList.contains('disabled')) {
                    updatePagination(currentPage + 1);
                }
            });

            // Inicializar la paginación al cargar la página (mostrar la primera página)
            updatePagination(1);
        });
    </script>

    <script>
        $(document).ready(function() {
            // Inicializar AOS para las animaciones del hero y las tarjetas
            if (window.AOS !== undefined) {
                AOS.init({
                    mirror: false,
                    duration: 800,
                    once: true
                });
                AOS.refresh();
            }
        });
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.webpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\globalcpa\resources\views/pages/courses.blade.php ENDPATH**/ ?>