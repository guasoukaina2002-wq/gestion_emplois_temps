<?php $__env->startSection('title', 'Planning par Formateur'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Planning par Formateur</h1>
        <p class="text-sm text-gray-500 mt-1">Consultez l'emploi du temps d'un formateur</p>
    </div>

    
    <div class="bg-white rounded-xl shadow p-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">Sélectionner un formateur</label>
        <div class="flex items-center gap-3 max-w-xl">
            <select
                onchange="if(this.value) window.location='<?php echo e(url('admin/planning/formateur')); ?>/' + this.value"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                <option value="">-- Choisir un formateur --</option>
                <?php $__currentLoopData = $formateurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formateur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($formateur->id); ?>">
                        <?php echo e(strtoupper($formateur->nom)); ?> <?php echo e($formateur->prenom); ?>

                        <?php if($formateur->specialite): ?> — <?php echo e($formateur->specialite); ?><?php endif; ?>
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <p class="text-xs text-gray-400 mt-2">Le planning s'affiche automatiquement après sélection.</p>
    </div>

    
    <?php if($formateurs->isNotEmpty()): ?>
        <?php
            $bySpecialite = $formateurs->groupBy(fn($f) => $f->specialite ?: 'Autre');
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $bySpecialite; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $specialite => $formateurList): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-700"><?php echo e($specialite); ?></h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        <?php $__currentLoopData = $formateurList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formateur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('admin.planning.formateur', $formateur->id)); ?>"
                                   class="flex items-center justify-between px-4 py-3 hover:bg-blue-50 transition-colors group">
                                    <div>
                                        <span class="font-medium text-gray-800 group-hover:text-blue-700 text-sm">
                                            <?php echo e(strtoupper($formateur->nom)); ?> <?php echo e($formateur->prenom); ?>

                                        </span>
                                        <span class="block text-xs text-gray-400"><?php echo e($formateur->matricule); ?></span>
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
            <p class="font-medium">Aucun formateur disponible.</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/admin/planning/formateurs.blade.php ENDPATH**/ ?>