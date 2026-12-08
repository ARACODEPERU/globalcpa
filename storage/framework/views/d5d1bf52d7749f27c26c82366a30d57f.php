<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reclamos y quejas</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { margin: 0; color: #1f2937; font-size: 10px; }
        h1 { font-size: 16px; margin: 0 0 4px; color: #002060; }
        .meta { font-size: 10px; color: #6b7280; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #eef2f7; color: #002060; font-size: 9px; text-transform: uppercase; }
        td { font-size: 9px; }
        .sin-registros { padding: 18px; text-align: center; color: #6b7280; border: 1px solid #d1d5db; }
        .pie { margin-top: 14px; font-size: 8px; color: #9ca3af; text-align: right; }
    </style>
</head>
<body>
    <h1>Libro de Reclamaciones - CPA Academy</h1>
    <div class="meta">
        Reclamos y quejas registrados
        <?php if($desde || $hasta): ?>
            del <?php echo e($desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'inicio'); ?>

            al <?php echo e($hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'hoy'); ?>

        <?php endif; ?>
        &middot; <?php echo e(count($filas)); ?> registro(s)
    </div>

    <?php if(count($filas) === 0): ?>
        <div class="sin-registros">No hay reclamos registrados en el rango seleccionado.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Folio</th>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Tipo</th>
                    <th>Reclamación</th>
                    <th>Estado</th>
                    <th>Atenciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $filas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($fila['fecha']); ?></td>
                        <td><?php echo e($fila['folio']); ?></td>
                        <td><?php echo e($fila['nombre']); ?></td>
                        <td><?php echo e($fila['documento']); ?></td>
                        <td><?php echo e($fila['email']); ?></td>
                        <td><?php echo e($fila['telefono']); ?></td>
                        <td><?php echo e($fila['tipo_bien']); ?></td>
                        <td><?php echo e($fila['tipo_reclamo']); ?></td>
                        <td><?php echo e($fila['estado']); ?></td>
                        <td><?php echo e($fila['atenciones']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="pie">Generado el <?php echo e($generado); ?></div>
</body>
</html>
<?php /**PATH C:\laragon\www\globalcpa\Modules\CRM\Resources\views/complaints_book/list_pdf.blade.php ENDPATH**/ ?>