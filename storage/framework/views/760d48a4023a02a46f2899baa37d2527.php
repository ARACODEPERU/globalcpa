<?php $__env->startSection('content'); ?>

    <style>
        .cert-hero {
            background-color: #c7121b;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 62px 62px;
            border-radius: 18px;
            color: #ffffff;
            text-align: center;
            padding: 30px 40px 34px;
            margin-top: 48px;
        }

        .cert-hero h1 {
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: #ffffff;
            margin: 0 auto 8px;
            max-width: 960px;
        }

        .cert-search {
            position: relative;
            max-width: 460px;
            margin: 26px auto 0;
        }

        .cert-search input {
            width: 100%;
            height: 56px;
            padding: 0 18px 0 46px;
            border: 0;
            border-radius: 10px;
            background: #ffffff;
            color: #1d1d1b;
            font-size: 0.95rem;
            outline: none;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.18);
        }

        .cert-search input::placeholder {
            color: #8b8f94;
        }

        .cert-search-btn {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            background: transparent;
            color: #1d1d1b;
            cursor: pointer;
        }

        .cert-search-btn svg {
            width: 17px;
            height: 17px;
        }

        @media (max-width: 767.98px) {
            .cert-hero { padding: 24px 22px 26px; }
            .cert-hero h1 { font-size: 1.85rem; }
        }
    </style>

    <div class="tap-top"><i data-feather="chevrons-up"></i></div>

    <div class="page-wrapper" id="pageWrapper">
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

        <div class="page-body-wrapper">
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

            <div class="page-body" x-data>
                <div class="container-fluid pb-5">

        <div class="cert-hero">
            <h1>Valida un certificado de CPA Academy</h1>

            <?php if($person == ""): ?>
                <form id="search-form" class="cert-search" method="get">
                    <button type="submit" class="cert-search-btn" aria-label="Buscar certificado">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </button>
                    <input type="search" id="default-search" placeholder="Ingresa Numero DNI" required
                        autocomplete="off" name="dni"/>
                </form>
            <?php endif; ?>
        </div>

        <?php if($person==""): ?>

        <script>
            document.getElementById('search-form').addEventListener('submit', function(event) {
                event.preventDefault(); // Detiene el envío normal del formulario

                const dniInput = document.getElementById('default-search');
                const dniValue = dniInput.value;

                // Construye la URL usando el valor del input
                const newAction = `<?php echo e(route('certificado_validar', ['dni' => '__DNI__'])); ?>`.replace('__DNI__', dniValue);

                // Redirige al usuario a la nueva URL
                window.location.href = newAction;
            });
        </script>

        <?php else: ?>
                    <div>
                        <div class="text-2xl"><?php echo e($person->full_name); ?></div>
                    <div class="profile-image-container">
                        <img src="<?php echo e(asset('storage/'.$person->image)); ?>" alt="<?php echo e($person->full_name); ?>" class="profile-image">
                    </div>
                </div>

                <style>
                .profile-image-container {
                    width: 60px;
                    height: 60px;
                    border: 2px solid #ccc; /* Borde del círculo vacío */
                    border-radius: 50%; /* Forma circular */
                    overflow: hidden; /* Oculta cualquier parte de la imagen que se salga */
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .profile-image {
                    max-width: 100%;
                    max-height: 100%;
                    object-fit: cover; /* Para que la imagen cubra el contenedor sin deformarse */
                }
                </style>
                <br><hr>
                <?php if(is_array($certificates) || $certificates instanceof \Illuminate\Support\Collection): ?>
                <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr class="text-2xl">
                                <th scope="col" class="py-3 px-6">
                                    Curso
                                </th>
                                <th scope="col" class="py-3 px-6">
                                    Fecha entregado
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <a href="<?php echo e(route('certificado_validar', ['dni'=>$person->number, 'course_id'=>$certificate->course_id])); ?>"><?php echo e($certificate->description); ?></a>
                                </td>
                                <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <?php echo e(explode(' ', $certificate->fecha)[0]); ?>

                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
        <?php endif; ?>

        
        <?php if($module): ?>
            <hr>
            <div class="mt-4">
                <?php if(!$person): ?>
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 text-center">
                        <p class="text-red-600 dark:text-red-400 font-medium">No se encontró la persona con el número de documento proporcionado.</p>
                    </div>
                <?php elseif(!$isEnrolled): ?>
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 text-center">
                        <p class="text-red-600 dark:text-red-400 font-medium">La persona no está inscrita en este curso.</p>
                    </div>
                <?php else: ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-500 px-6 py-4">
                            <h3 class="text-white font-bold text-lg">Certificado de Módulo - Verificación</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-6">
                                <?php if($person->image): ?>
                                    <img src="<?php echo e(asset('storage/'.$person->image)); ?>" alt="<?php echo e($person->full_name); ?>" class="w-16 h-16 rounded-full object-cover border-2 border-gray-200">
                                <?php else: ?>
                                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($person->full_name)); ?>&size=64&rounded=true" alt="<?php echo e($person->full_name); ?>" class="w-16 h-16 rounded-full">
                                <?php endif; ?>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($person->full_name); ?></h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">DNI: <?php echo e($person->number); ?></p>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Curso</p>
                                <p class="font-semibold text-gray-900 dark:text-white"><?php echo e($module->course->description ?? 'N/A'); ?></p>
                            </div>

                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Módulo</p>
                                <p class="font-semibold text-gray-900 dark:text-white"><?php echo e($module->description ?? 'N/A'); ?></p>
                            </div>

                            <?php if($moduleThemes->count() > 0): ?>
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Contenido del Módulo</p>
                                    <div class="space-y-3">
                                        <?php $__currentLoopData = $moduleThemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $theme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                                                <h5 class="font-medium text-gray-900 dark:text-white mb-2">
                                                    <span class="text-blue-500"><?php echo e($index + 1); ?>.</span> <?php echo e($theme['description']); ?>

                                                </h5>
                                                <?php if($theme['contents']->count() > 0): ?>
                                                    <ul class="ml-6 space-y-1">
                                                        <?php $__currentLoopData = $theme['contents']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li class="text-sm text-gray-600 dark:text-gray-300 flex items-center gap-2">
                                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                                </svg>
                                                                <?php echo e($content['description']); ?>

                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <hr>
        <?php if($course != "" && !empty($certificates) && is_iterable($certificates) && $certificates->count() > 0): ?>
        <div class="card group p-5"><p class="">
            <?php echo $certificates->last()->curriculum_plan ?? 'No existe Registro, Verifica el curso y el número del Alumno.'; ?>

          </p>
        </div>
        <?php endif; ?>

                </div>
            </div>
        </div>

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
        let currentIndex = 0;
        const slides = document.querySelector('.slides');
        const totalSlides = document.querySelectorAll('.slide').length;

        function showNextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            const offset = -currentIndex * 100;
            slides.style.transform = `translateX(${offset}%)`;
        }

        setInterval(showNextSlide, 3000); // Cambia cada 3 segundos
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.webpage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\globalcpa\Modules/Academic\Resources/views/certificado_validar/certificado_validar.blade.php ENDPATH**/ ?>