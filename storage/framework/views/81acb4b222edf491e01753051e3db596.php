<?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($kind = $section['kind'] ?? ''); ?>

    <?php if($kind === 'hero' && ($showHero ?? true)): ?>
        <header class="legal-hero">
            <?php if(! empty($section['eyebrow'])): ?>
                <span class="legal-hero-eyebrow"><?php echo e($section['eyebrow']); ?></span>
            <?php endif; ?>
            <h1><?php echo e($section['title'] ?: $document->title); ?></h1>
            <p class="legal-date">
                <?php echo e($section['date_text'] ?: ($document->effective_from ? 'Vigente desde el ' . $document->effective_from->format('d/m/Y') : '')); ?>

            </p>
            <?php if(! empty($section['body'])): ?>
                <div class="legal-lead"><?php echo $section['body']; ?></div>
            <?php endif; ?>
        </header>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($kind = $section['kind'] ?? ''); ?>

    <?php if($kind === 'notice'): ?>
        <div class="legal-notice legal-notice-<?php echo e($section['tone'] ?? 'info'); ?>">
            <?php if(! empty($section['title'])): ?>
                <strong><?php echo e($section['title']); ?></strong>
            <?php endif; ?>
            <?php echo $section['body'] ?? ''; ?>

        </div>
    <?php elseif($kind === 'highlights' || $kind === 'cards'): ?>
        <div class="legal-cards">
            <?php $__currentLoopData = ($section['items'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="legal-card-item">
                    <?php if(! empty($item['value'])): ?>
                        <div class="legal-hero-eyebrow" style="color:#002060;background:#eef2f7;border-color:#e2e8f0;"><?php echo e($item['value']); ?></div>
                    <?php endif; ?>
                    <?php if(! empty($item['title'])): ?>
                        <h3><?php echo e($item['title']); ?></h3>
                    <?php endif; ?>
                    <?php if(! empty($item['body'])): ?>
                        <p><?php echo $item['body']; ?></p>
                    <?php endif; ?>
                    <?php if(! empty($item['link'])): ?>
                        <a href="<?php echo e($item['link']); ?>" class="d-inline-block mt-2"><?php echo e($item['label'] ?: 'Ver más'); ?></a>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php elseif($kind === 'rich_text'): ?>
        <div class="legal-card mb-4">
            <?php if(! empty($section['title'])): ?>
                <h2 style="font-size:1.12rem;color:#002060;font-weight:700;margin-bottom:12px;"><?php echo e($section['title']); ?></h2>
            <?php endif; ?>
            <?php echo $section['body'] ?? ''; ?>

        </div>
    <?php elseif($kind === 'legal_sections'): ?>
        <?php ($items = array_values($section['items'] ?? [])); ?>

        <div class="row gy-4">
            <?php if(($design['show_index'] ?? true) && count($items) > 1): ?>
                <div class="col-lg-3">
                    <nav class="legal-index" aria-label="Índice del documento">
                        <h2>Contenido</h2>
                        <ol>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="#clausula-<?php echo e($index + 1); ?>"><?php echo e($item['title'] ?? ('Sección ' . ($index + 1))); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    </nav>
                </div>
            <?php endif; ?>

            <div class="<?php echo e(($design['show_index'] ?? true) && count($items) > 1 ? 'col-lg-9' : 'col-12'); ?>">
                <div class="legal-card">
                    <?php if(! empty($section['title'])): ?>
                        <h2 style="font-size:1.2rem;color:#002060;font-weight:700;margin-bottom:18px;"><?php echo e($section['title']); ?></h2>
                    <?php endif; ?>

                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <section class="legal-clause" id="clausula-<?php echo e($index + 1); ?>">
                            <?php if(! empty($item['title'])): ?>
                                <h2><?php echo e($item['title']); ?></h2>
                            <?php endif; ?>
                            <?php echo $item['body'] ?? ''; ?>

                        </section>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    <?php elseif($kind === 'contact'): ?>
        <div class="legal-card mb-4">
            <?php if(! empty($section['title'])): ?>
                <h2 style="font-size:1.12rem;color:#002060;font-weight:700;margin-bottom:12px;"><?php echo e($section['title']); ?></h2>
            <?php endif; ?>
            <?php $__currentLoopData = ($section['items'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p style="margin-bottom:8px;">
                    <?php if(! empty($item['title'])): ?>
                        <strong><?php echo e($item['title']); ?></strong>
                    <?php endif; ?>
                    <?php echo $item['body'] ?? ''; ?>

                    <?php if(! empty($item['link'])): ?>
                        <a href="<?php echo e($item['link']); ?>"><?php echo e($item['label'] ?: $item['link']); ?></a>
                    <?php endif; ?>
                </p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php elseif($kind === 'cta'): ?>
        <div class="legal-card text-center">
            <?php if(! empty($section['title'])): ?>
                <h2 style="font-size:1.12rem;color:#002060;font-weight:700;margin-bottom:10px;"><?php echo e($section['title']); ?></h2>
            <?php endif; ?>
            <?php echo $section['body'] ?? ''; ?>

            <?php if(! empty($section['button_text']) && ! empty($section['button_link'])): ?>
                <a href="<?php echo e($section['button_link']); ?>" class="btn btn-primary mt-3"><?php echo e($section['button_text']); ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\globalcpa\Modules\CMS\Resources\views/legal_document/sections.blade.php ENDPATH**/ ?>