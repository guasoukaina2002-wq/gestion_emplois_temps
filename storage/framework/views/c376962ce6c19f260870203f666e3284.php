<?php $__env->startSection('title', 'Planning — Salle '.$salle->code); ?>

<?php $__env->startSection('content'); ?>
<?php
    $typeLabel = $salle->type === 'SC' ? 'Salle de Cours' : ($salle->type === 'SM' ? 'Salle Multimédia' : $salle->type);
?>

<div class="space-y-6">
    
    <div class="flex items-center justify-between">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 shadow-sm pb-2">Planning de la Salle: <?php echo e($salle->code); ?></h1>
            <p class="mt-2 text-sm text-gray-700">Type: <?php echo e($typeLabel); ?> | Capacité: <?php echo e($salle->capacite); ?> places</p>
        </div>
        <div class="mt-4 sm:mt-0 flex flex-col items-end gap-2">
            <form method="GET" class="flex items-center gap-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                <label for="week" class="text-sm font-medium text-gray-700">Semaine du :</label>
                <input type="date" name="week" id="week" value="<?php echo e($week); ?>" class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
            </form>
            <div class="flex gap-2 mt-2">
            <a target="_blank" href="<?php echo e(route('admin.export.salle', ['salle' => $salle->id, 'week' => $week])); ?>" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                Exporter PDF
            </a>
            <a href="<?php echo e(route('admin.planning.salles')); ?>" class="ml-2 inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 text-decoration-none">
                Retour
            </a>
            <a href="<?php echo e(route('admin.seances.create')); ?>"
               class="ml-2 bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Planifier une séance
            </a>
            </div>
        </div>
    </div>

    
    <?php echo $__env->make('partials.calendar-grid', [
        'grid'     => $grid,
        'mode'     => 'salle',
        'title'    => 'Salle : ' . $salle->code,
        'subtitle' => $typeLabel . ($salle->capacite ? ' — ' . $salle->capacite . ' places' : ''),
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/admin/planning/salle.blade.php ENDPATH**/ ?>