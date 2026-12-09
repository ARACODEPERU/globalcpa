<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reclamo <?php echo e($book->composite_code); ?></title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { margin: 0; color: #1f2937; font-size: 11px; }
        h1 { font-size: 17px; margin: 0 0 2px; color: #002060; }
        h2 { font-size: 12px; margin: 18px 0 6px; color: #002060; text-transform: uppercase; letter-spacing: .04em; }
        .meta { font-size: 10px; color: #6b7280; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #eef2f7; color: #002060; font-size: 10px; }
        td.label { width: 32%; background: #f9fafb; font-weight: bold; }
        .estado { display: inline-block; padding: 3px 10px; border: 1px solid #002060; border-radius: 4px; color: #002060; font-size: 10px; }
        .pie { margin-top: 18px; font-size: 9px; color: #9ca3af; text-align: right; }
        .sin-atenciones { padding: 14px; text-align: center; color: #6b7280; border: 1px solid #d1d5db; }
    </style>
</head>
<body>
    <h1>Libro de Reclamaciones - CPA Academy</h1>
    <div class="meta">
        Folio <?php echo e($book->composite_code); ?> &middot; Registrado el <?php echo e(optional($book->created_at)->format('d/m/Y H:i')); ?>

        &middot; <span class="estado"><?php echo e($estado); ?></span>
    </div>

    <h2>Datos del reclamo</h2>
    <table>
        <tbody>
            <?php $__currentLoopData = $detalle; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="label"><?php echo e($item['label']); ?></td>
                    <td><?php echo e($item['value'] !== '' ? $item['value'] : '--'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <h2>Historial de atenciones</h2>

    <?php if(count($atenciones) === 0): ?>
        <div class="sin-atenciones">El reclamo todavía no tiene atenciones registradas.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha atención</th>
                    <th>Fecha solución</th>
                    <th>Estado</th>
                    <th>Prioridad</th>
                    <th>Medio</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $atenciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $atencion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($atencion['fecha_atencion']); ?></td>
                        <td><?php echo e($atencion['fecha_solucion']); ?></td>
                        <td><?php echo e($atencion['estado']); ?></td>
                        <td><?php echo e($atencion['prioridad']); ?></td>
                        <td><?php echo e($atencion['medio']); ?></td>
                    </tr>
                    <tr>
                        <td colspan="5">
                            <strong>Acciones realizadas:</strong> <?php echo e($atencion['acciones'] ?: '--'); ?><br>
                            <strong>Respuesta del consumidor:</strong> <?php echo e($atencion['respuesta'] ?: '--'); ?>

                            <?php if($atencion['archivo']): ?>
                                <br><strong>Archivo adjunto:</strong> <?php echo e($atencion['archivo']); ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="pie">Generado el <?php echo e($generado); ?></div>
</body>
</html>
<?php /**PATH C:\laragon\www\globalcpa\Modules\CRM\Resources\views/complaints_book/pdf.blade.php ENDPATH**/ ?>