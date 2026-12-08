<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<?php
    $company = \App\Models\Company::first();
?>
<head>
    <?php
        $gtm = \App\Support\PageSnippet::parts();
    ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    
    <?php if (isset($component)) { $__componentOriginalaf75bb40c3eabab061c680ea9d649124 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaf75bb40c3eabab061c680ea9d649124 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.consent-default','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('consent-default'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaf75bb40c3eabab061c680ea9d649124)): ?>
<?php $attributes = $__attributesOriginalaf75bb40c3eabab061c680ea9d649124; ?>
<?php unset($__attributesOriginalaf75bb40c3eabab061c680ea9d649124); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaf75bb40c3eabab061c680ea9d649124)): ?>
<?php $component = $__componentOriginalaf75bb40c3eabab061c680ea9d649124; ?>
<?php unset($__componentOriginalaf75bb40c3eabab061c680ea9d649124); ?>
<?php endif; ?>

    
    <?php echo $gtm['head']; ?>


    <title inertia><?php echo e(config('app.name', 'Laravel')); ?></title>
    <?php if($company && $company->isotipo): ?>
        <link rel="icon" href="<?php echo e(asset('storage/' . $company->isotipo)); ?>">
    <?php else: ?>
        <link rel="icon" href="<?php echo e(asset('img/isotipo.png')); ?>">
    <?php endif; ?>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <script src="<?php echo e(asset('js/traffic-tracking.js')); ?>"></script>
    <!-- Scripts -->
    <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
    <?php
        $parts = explode('::', $page['component']);
    ?>
    <?php if(count($parts) > 1): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js', "Modules/{$parts[0]}/Resources/assets/js/Pages/{$parts[1]}.vue"]); ?>
    <?php else: ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"]); ?>
    <?php endif; ?>
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->head; } ?>

    
    <script src="<?php echo e(asset('js/clarity-mask.js')); ?>" defer></script>

    <style>
        .swal2-container {
            z-index: 99999999 !important;
        }
    </style>
</head>

<body>
    
    <?php echo $gtm['body']; ?>

    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->body; } elseif (config('inertia.use_script_element_for_initial_page')) { ?><script data-page="app" type="application/json"><?php echo json_encode($page, JSON_HEX_TAG); ?></script><div id="app"></div><?php } else { ?><div id="app" data-page="<?php echo e(json_encode($page)); ?>"></div><?php } ?>
    <script>
        window.assetUrl = <?php echo json_encode(asset(''), 15, 512) ?>;
    </script>

    <?php if(auth()->guard()->guest()): ?>
        
        <?php if (isset($component)) { $__componentOriginalc9a444847199706cc717ef1cca726ac1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc9a444847199706cc717ef1cca726ac1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.consent-scripts','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('consent-scripts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc9a444847199706cc717ef1cca726ac1)): ?>
<?php $attributes = $__attributesOriginalc9a444847199706cc717ef1cca726ac1; ?>
<?php unset($__attributesOriginalc9a444847199706cc717ef1cca726ac1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc9a444847199706cc717ef1cca726ac1)): ?>
<?php $component = $__componentOriginalc9a444847199706cc717ef1cca726ac1; ?>
<?php unset($__componentOriginalc9a444847199706cc717ef1cca726ac1); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal9dafd0dec85bc67c15122bf1f9f7a23a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9dafd0dec85bc67c15122bf1f9f7a23a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cookies-notice','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cookies-notice'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9dafd0dec85bc67c15122bf1f9f7a23a)): ?>
<?php $attributes = $__attributesOriginal9dafd0dec85bc67c15122bf1f9f7a23a; ?>
<?php unset($__attributesOriginal9dafd0dec85bc67c15122bf1f9f7a23a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9dafd0dec85bc67c15122bf1f9f7a23a)): ?>
<?php $component = $__componentOriginal9dafd0dec85bc67c15122bf1f9f7a23a; ?>
<?php unset($__componentOriginal9dafd0dec85bc67c15122bf1f9f7a23a); ?>
<?php endif; ?>
    <?php endif; ?>

</body>

</html>
<?php /**PATH C:\laragon\www\globalcpa\resources\views/app.blade.php ENDPATH**/ ?>