<?php $__env->startSection('title', 'Tableau de bord'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
    <p class="text-gray-500 text-sm">Vue d'ensemble de la planification</p>
</div>


<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <?php
        $cards = [
            ['label' => 'Groupes', 'value' => $stats['groupes'], 'color' => 'blue', 'icon' => '👥', 'route' => 'admin.groupes.index'],
            ['label' => 'Formateurs', 'value' => $stats['formateurs'], 'color' => 'teal', 'icon' => '👨‍🏫', 'route' => 'admin.formateurs.index'],
            ['label' => 'Salles', 'value' => $stats['salles'], 'color' => 'indigo', 'icon' => '🏫', 'route' => 'admin.salles.index'],
            ['label' => 'Séances planifiées', 'value' => $stats['seances'], 'color' => 'violet', 'icon' => '📅', 'route' => 'admin.seances.index'],
        ];
    ?>

    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($card['route'])); ?>"
           class="bg-white rounded-xl shadow p-5 flex items-center gap-4 hover:shadow-md transition group">
            <div class="text-3xl"><?php echo e($card['icon']); ?></div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo e($card['value']); ?></p>
                <p class="text-sm text-gray-500"><?php echo e($card['label']); ?></p>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-5">
        <h2 class="font-bold text-gray-700 mb-3">Actions rapides</h2>
        <div class="flex flex-col gap-2">
            <a href="<?php echo e(route('admin.seances.create')); ?>"
               class="bg-blue-700 text-white text-sm py-2 px-4 rounded-lg hover:bg-blue-800 transition text-center">
                + Planifier une séance
            </a>
            <a href="<?php echo e(route('admin.groupes.create')); ?>"
               class="bg-teal-600 text-white text-sm py-2 px-4 rounded-lg hover:bg-teal-700 transition text-center">
                + Ajouter un groupe
            </a>
            <a href="<?php echo e(route('admin.formateurs.create')); ?>"
               class="bg-indigo-600 text-white text-sm py-2 px-4 rounded-lg hover:bg-indigo-700 transition text-center">
                + Ajouter un formateur
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <h2 class="font-bold text-gray-700 mb-3">Consulter les plannings</h2>
        <div class="flex flex-col gap-2">
            <a href="<?php echo e(route('admin.planning.groupes')); ?>"
               class="border border-blue-200 text-blue-700 text-sm py-2 px-4 rounded-lg hover:bg-blue-50 transition text-center">
                Planning par groupe
            </a>
            <a href="<?php echo e(route('admin.planning.formateurs')); ?>"
               class="border border-blue-200 text-blue-700 text-sm py-2 px-4 rounded-lg hover:bg-blue-50 transition text-center">
                Planning par formateur
            </a>
            <a href="<?php echo e(route('admin.planning.salles')); ?>"
               class="border border-blue-200 text-blue-700 text-sm py-2 px-4 rounded-lg hover:bg-blue-50 transition text-center">
                Planning par salle
            </a>
        </div>
    </div>
</div>


<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-700">Dernières séances ajoutées</h2>
        <a href="<?php echo e(route('admin.seances.index')); ?>" class="text-sm text-blue-600 hover:underline">Voir tout</a>
    </div>
    <?php if($recentSeances->isEmpty()): ?>
        <div class="px-6 py-8 text-center text-gray-400">Aucune séance planifiée.</div>
    <?php else: ?>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Groupe</th>
                    <th class="px-4 py-3 text-left">Formateur</th>
                    <th class="px-4 py-3 text-left">Salle</th>
                    <th class="px-4 py-3 text-left">Jour</th>
                    <th class="px-4 py-3 text-left">Créneau</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__currentLoopData = $recentSeances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium"><?php echo e($seance->groupe->code); ?></td>
                        <td class="px-4 py-3"><?php echo e($seance->formateur->prenom); ?> <?php echo e($seance->formateur->nom); ?></td>
                        <td class="px-4 py-3"><?php echo e($seance->salle->code); ?></td>
                        <td class="px-4 py-3 capitalize"><?php echo e($seance->jour); ?></td>
                        <td class="px-4 py-3"><?php echo e($seance->heure_debut); ?> – <?php echo e($seance->heure_fin); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>