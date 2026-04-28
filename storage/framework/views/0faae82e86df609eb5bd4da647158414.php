<?php $__env->startSection('title', 'Séances'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Séances planifiées</h1>
            <p class="text-sm text-gray-500 mt-1">Vue d'ensemble de toutes les séances de formation</p>
        </div>
        <a href="<?php echo e(route('admin.seances.create')); ?>"
           class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm inline-flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Planifier une séance
        </a>
    </div>

    
    <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <?php if($seances->isEmpty()): ?>
            <div class="text-center py-16 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="font-medium">Aucune séance planifiée.</p>
                <p class="text-xs mt-1">Commencez par planifier une séance.</p>
            </div>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Groupe</th>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Formateur</th>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Salle</th>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Jour</th>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Créneau</th>
                        <th class="text-right px-5 py-3 font-semibold uppercase tracking-wide text-xs">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__currentLoopData = $seances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <span class="font-medium text-gray-800"><?php echo e($seance->groupe->code); ?></span>
                            </td>
                            <td class="px-5 py-3 text-gray-700">
                                <?php echo e($seance->formateur->nom); ?> <?php echo e($seance->formateur->prenom); ?>

                            </td>
                            <td class="px-5 py-3 text-gray-700">
                                <?php echo e($seance->salle->code); ?>

                            </td>
                            <td class="px-5 py-3 text-gray-700 capitalize">
                                <?php echo e($seance->jour); ?>

                            </td>
                            <td class="px-5 py-3 text-gray-700">
                                <?php echo e($seance->heure_debut); ?> – <?php echo e($seance->heure_fin); ?>

                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="<?php echo e(route('admin.seances.edit', $seance)); ?>"
                                       class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm">
                                        Modifier
                                    </a>
                                    <form action="<?php echo e(route('admin.seances.destroy', $seance)); ?>" method="POST"
                                          onsubmit="return confirm('Supprimer cette séance ?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                class="bg-red-600 text-white px-3 py-1.5 rounded text-xs hover:bg-red-700">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <?php if($seances->hasPages()): ?>
                <div class="px-5 py-4 border-t border-gray-100">
                    <?php echo e($seances->links()); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/admin/seances/index.blade.php ENDPATH**/ ?>