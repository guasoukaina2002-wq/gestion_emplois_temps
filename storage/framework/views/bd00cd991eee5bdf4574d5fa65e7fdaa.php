<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto mb-10 text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
            Emplois du Temps
        </h2>
        <p class="mt-4 text-lg text-gray-500">
            Sélectionnez votre filière et votre groupe pour consulter le planning de la semaine.
        </p>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:p-6">
            <form action="<?php echo e(route('home')); ?>" method="GET" class="space-y-4 sm:flex sm:space-y-0 sm:gap-4 sm:items-end rounded-md" id="filter-form">
                <div class="w-full sm:w-1/2">
                    <label for="filiere_id" class="block text-sm font-medium text-gray-700">Filière</label>
                    <select id="filiere_id" name="filiere_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md" required>
                        <option value="">Sélectionnez une filière</option>
                        <?php $__currentLoopData = $filieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiere): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($filiere->id); ?>" <?php echo e(request('filiere_id') == $filiere->id ? 'selected' : ''); ?>>
                                <?php echo e($filiere->nom); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="w-full sm:w-1/2">
                    <label for="groupe_id" class="block text-sm font-medium text-gray-700">Groupe</label>
                    <select id="groupe_id" name="groupe_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md" required <?php echo e(request('filiere_id') ? '' : 'disabled'); ?>>
                        <option value="">Sélectionnez d'abord un groupe</option>
                        <?php if(isset($groupes)): ?>
                            <?php $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g->id); ?>" <?php echo e(request('groupe_id') == $g->id ? 'selected' : ''); ?>>
                                    <?php echo e($g->code); ?> (<?php echo e($g->annee); ?>e Année)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div>
                    <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Afficher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if(isset($grid)): ?>
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center bg-gray-50 border-b border-gray-200">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Planning du groupe : <span class="font-bold text-blue-600"><?php echo e($groupe->code); ?></span>
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        <?php echo e($groupe->filiere->nom); ?>

                    </p>
                </div>
            </div>
            <div class="border-t border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" style="table-layout: fixed;">
                        <thead class="bg-blue-600">
                            <tr>
                                <th scope="col" class="w-32 px-4 py-3 text-center text-xs font-medium text-white uppercase tracking-wider border-r border-blue-500">
                                    Jour / Horaire
                                </th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white uppercase tracking-wider border-r border-blue-500">
                                    08:30 <span class="px-2">-</span> 11:00
                                </th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white uppercase tracking-wider border-r border-blue-500">
                                    11:00 <span class="px-2">-</span> 13:30
                                </th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white uppercase tracking-wider border-r border-blue-500">
                                    13:30 <span class="px-2">-</span> 16:00
                                </th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">
                                    16:00 <span class="px-2">-</span> 18:30
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50 text-center border-r border-gray-200 uppercase">
                                        <?php echo e(ucfirst($jour)); ?>

                                    </td>
                                    <?php for($c = 1; $c <= 4; $c++): ?>
                                        <?php
                                            $seance = $grid[$jour][$c];
                                        ?>
                                        <td class="px-2 py-4 whitespace-normal text-sm text-center border-r border-gray-200 <?php echo e($seance ? 'bg-blue-100' : 'bg-white'); ?>">
                                            <?php if($seance): ?>
                                                <div class="font-bold text-blue-800">
                                                    FORMATEUR : <?php echo e(strtoupper($seance->formateur->nom)); ?> <?php echo e(strtoupper($seance->formateur->prenom)); ?>

                                                </div>
                                                <div class="text-blue-600 font-medium mt-1">
                                                    SALLE : <?php echo e($seance->salle->code); ?>

                                                </div>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php elseif(request('groupe_id')): ?>
        <div class="rounded-md bg-yellow-50 p-4 mt-8">
            <div class="flex">
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Aucun planning disponible pour ce groupe.</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filiereSelect = document.getElementById('filiere_id');
        const groupeSelect = document.getElementById('groupe_id');

        filiereSelect.addEventListener('change', function() {
            const filiereId = this.value;
            
            // Masquer les groupes actuels et désactiver le menu
            groupeSelect.innerHTML = '<option value="">Chargement...</option>';
            groupeSelect.disabled = true;

            if (filiereId) {
                fetch(`/api/groupes?filiere_id=${filiereId}`)
                    .then(response => response.json())
                    .then(data => {
                        groupeSelect.innerHTML = '<option value="">Sélectionnez un groupe</option>';
                        data.forEach(groupe => {
                            const option = document.createElement('option');
                            option.value = groupe.id;
                            option.textContent = `${groupe.code} (${groupe.annee}e Année)`;
                            groupeSelect.appendChild(option);
                        });
                        groupeSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        groupeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                    });
            } else {
                groupeSelect.innerHTML = '<option value="">Sélectionnez d\'abord une filière</option>';
                groupeSelect.disabled = true;
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/public/planning.blade.php ENDPATH**/ ?>