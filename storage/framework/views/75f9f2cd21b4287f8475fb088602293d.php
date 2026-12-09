
<?php $__currentLoopData = \App\Support\TrackingScripts::blocks(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <template data-cpa-consent="<?php echo e($block['category']); ?>" data-cpa-code="<?php echo e($block['code']); ?>"><?php echo $block['html']; ?></template>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\globalcpa\resources\views/components/consent-scripts.blade.php ENDPATH**/ ?>