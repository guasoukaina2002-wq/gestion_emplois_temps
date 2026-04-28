
<?php
    $jours = ['lundi' => 'Lundi', 'mardi' => 'Mardi', 'mercredi' => 'Mercredi',
              'jeudi' => 'Jeudi', 'vendredi' => 'Vendredi', 'samedi' => 'Samedi'];
    $creneaux = [
        1 => ['08:30', '11:00'],
        2 => ['11:00', '13:30'],
        3 => ['13:30', '16:00'],
        4 => ['16:00', '18:30'],
    ];
    $totalSeances = 0;
    foreach ($grid as $jourData) {
        foreach ($jourData as $s) {
            if ($s !== null) $totalSeances++;
        }
    }
    $masseHoraire = $totalSeances * 2.5;
?>

<div class="bg-white rounded-xl shadow overflow-hidden">
    
    <div class="bg-blue-800 text-white px-6 py-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-bold"><?php echo e($title); ?></h2>
            <?php if(isset($subtitle)): ?><p class="text-blue-200 text-sm"><?php echo e($subtitle); ?></p><?php endif; ?>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="text-sm text-blue-200">Masse Horaire Hebdomadaire</p>
                <p class="text-2xl font-bold"><?php echo e($masseHoraire); ?>h</p>
            </div>
            <button onclick="window.print()"
                    class="no-print bg-white text-blue-800 px-3 py-2 rounded-lg text-xs font-semibold hover:bg-blue-50 transition flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Exporter
            </button>
        </div>
    </div>

    
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-blue-900 text-white">
                    <th class="px-4 py-3 text-left font-semibold border border-blue-700 w-28">Jour / Horaire</th>
                    <?php $__currentLoopData = $creneaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $times): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="px-4 py-3 text-center font-semibold border border-blue-700">
                            <?php echo e($times[0]); ?> – <?php echo e($times[1]); ?>

                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $jours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jourKey => $jourLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="<?php echo e($loop->even ? 'bg-gray-50' : 'bg-white'); ?> hover:bg-blue-50 transition">
                        <td class="px-4 py-3 font-semibold text-blue-800 border border-gray-200 bg-blue-50">
                            <?php echo e($jourLabel); ?>

                        </td>
                        <?php for($c = 1; $c <= 4; $c++): ?>
                            <?php $seance = $grid[$jourKey][$c] ?? null; ?>
                            <td class="border border-gray-200 px-2 py-2 text-center align-middle">
                                <?php if($seance): ?>
                                    <div class="bg-teal-500 text-white rounded-lg px-3 py-2 text-xs font-medium leading-tight shadow-sm">
                                        <?php if($mode === 'formateur'): ?>
                                            <div class="font-bold"><?php echo e($seance->groupe->code); ?></div>
                                            <div class="text-teal-100">SALLE : <?php echo e($seance->salle->code); ?></div>
                                        <?php elseif($mode === 'groupe'): ?>
                                            <div class="font-bold"><?php echo e(strtoupper($seance->formateur->nom)); ?> <?php echo e($seance->formateur->prenom); ?></div>
                                            <div class="text-teal-100">SALLE : <?php echo e($seance->salle->code); ?></div>
                                        <?php else: ?> 
                                            <div class="font-bold"><?php echo e($seance->groupe->code); ?></div>
                                            <div class="text-teal-100"><?php echo e(strtoupper($seance->formateur->nom)); ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-300 text-lg">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/partials/calendar-grid.blade.php ENDPATH**/ ?>