<?php $__env->startSection('title', 'Planning par Groupe'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Planning par Groupe</h1>
        <p class="text-sm text-gray-500 mt-1">Consultez l'emploi du temps d'un groupe de stagiaires</p>
    </div>

    
    <div class="bg-white rounded-xl shadow p-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">Sélectionner un groupe</label>
        <div class="flex items-center gap-3 max-w-xl">
            <select
                onchange="if(this.value) window.location='<?php echo e(url('admin/planning/groupe')); ?>/' + this.value"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                <option value="">-- Choisir un groupe --</option>
                <?php $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($groupe->id); ?>">
                        <?php echo e($groupe->code); ?> — <?php echo e($groupe->filiere->nom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <p class="text-xs text-gray-400 mt-2">Le planning s'affiche automatiquement après sélection.</p>
    </div>

    
    <?php if($groupes->isNotEmpty()): ?>
        <?php
            $byFiliere = $groupes->groupBy(fn($g) => $g->filiere->nom);
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $byFiliere; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiereName => $groupeList): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-700"><?php echo e($filiereName); ?></h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        <?php $__currentLoopData = $groupeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('admin.planning.groupe', $groupe->id)); ?>"
                                   class="flex items-center justify-between px-4 py-3 hover:bg-blue-50 transition-colors group">
                                    <div>
                                        <span class="font-medium text-gray-800 group-hover:text-blue-700 text-sm">
                                            <?php echo e($groupe->code); ?>

                                        </span>
                                        <span class="ml-2 text-xs text-gray-400"><?php echo e($groupe->annee); ?><?php echo e($groupe->annee == 1 ? 'ère' : 'ème'); ?> Année</span>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow p-10 text-center text-gray-400">
            <p class="font-medium">Aucun groupe disponible.</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/admin/planning/groupes.blade.php ENDPATH**/ ?>