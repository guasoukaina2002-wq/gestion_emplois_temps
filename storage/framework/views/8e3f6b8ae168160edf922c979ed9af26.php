<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900 shadow-sm border-gray-200 border-b pb-2 w-full">
            Recherche de planning
        </h2>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="<?php echo e(route('formateur.planning')); ?>" method="GET" class="space-y-4 sm:flex sm:space-y-0 sm:gap-4 sm:items-end">
                <div class="w-full sm:w-1/2">
                    <label for="filiere_id" class="block text-sm font-medium text-gray-700">Filière</label>
                    <select id="filiere_id" name="filiere_id" class="mt-1 block w-full pl-3 pr-10 py-2 border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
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
                    <select id="groupe_id" name="groupe_id" class="mt-1 block w-full pl-3 pr-10 py-2 border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md" <?php echo e(request('filiere_id') ? '' : 'disabled'); ?>>
                        <option value="">Sélectionnez d'abord une filière</option>
                        <?php if(isset($groupes)): ?>
                            <?php $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g->id); ?>" <?php echo e(request('groupe_id') == $g->id ? 'selected' : ''); ?>>
                                    <?php echo e($g->code); ?> (<?php echo e($g->annee); ?>e Année)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 shadow border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Afficher
                    </button>
                    <?php if(request('groupe_id') || request('filiere_id')): ?>
                        <a href="<?php echo e(route('formateur.planning')); ?>" class="inline-flex justify-center py-2 px-4 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow">
                            Mon planning
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if(isset($grid)): ?>
        <div class="bg-white shadow sm:rounded-lg overflow-hidden mt-6">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center bg-gray-50 border-b border-gray-200">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        <?php if(isset($isOwnPlanning) && $isOwnPlanning): ?>
                            Mon Emploi du Temps Personnel
                        <?php else: ?>
                            Planning du groupe : <span class="font-bold text-blue-600"><?php echo e($groupe->code); ?></span>
                        <?php endif; ?>
                    </h3>
                </div>
                <?php if(isset($isOwnPlanning) && $isOwnPlanning && isset($formateur)): ?>
                    <a target="_blank" href="<?php echo e(route('formateur.export.formateur', $formateur)); ?>" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        Exporter PDF
                    </a>
                <?php elseif(isset($groupe)): ?>
                    <a target="_blank" href="<?php echo e(route('formateur.export.groupe', $groupe)); ?>" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        Exporter PDF
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="border-t border-gray-200 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" style="table-layout: fixed;">
                    <thead class="bg-blue-600">
                        <tr>
                            <th scope="col" class="w-32 px-4 py-3 text-center text-xs font-medium text-white uppercase border-r border-blue-500">Jour / Horaire</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white shadow uppercase border-r border-blue-500">08:30 - 11:00</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white shadow uppercase border-r border-blue-500">11:00 - 13:30</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white shadow uppercase border-r border-blue-500">13:30 - 16:00</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-white shadow uppercase">16:00 - 18:30</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50 text-center border-r border-gray-200 uppercase">
                                    <?php echo e(ucfirst($jour)); ?>

                                </td>
                                <?php for($c = 1; $c <= 4; $c++): ?>
                                    <?php $seance = $grid[$jour][$c]; ?>
                                    <td class="px-2 py-4 whitespace-normal text-sm text-center border-r border-gray-200 <?php echo e($seance ? 'bg-blue-100' : 'bg-white'); ?>">
                                        <?php if($seance): ?>
                                            <?php if(isset($isOwnPlanning) && $isOwnPlanning): ?>
                                                <div class="font-bold text-blue-800">
                                                    GROUPE : <?php echo e(strtoupper($seance->groupe->code)); ?>

                                                </div>
                                            <?php else: ?>
                                                <div class="font-bold text-blue-800">
                                                    FORMATEUR : <?php echo e(strtoupper($seance->formateur->nom)); ?> <?php echo e(strtoupper($seance->formateur->prenom)); ?>

                                                </div>
                                            <?php endif; ?>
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
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filiereSelect = document.getElementById('filiere_id');
        const groupeSelect = document.getElementById('groupe_id');

        filiereSelect.addEventListener('change', function() {
            const filiereId = this.value;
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
                    });
            } else {
                groupeSelect.innerHTML = '<option value="">Sélectionnez d\'abord une filière</option>';
                groupeSelect.disabled = true;
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/formateur/planning.blade.php ENDPATH**/ ?>