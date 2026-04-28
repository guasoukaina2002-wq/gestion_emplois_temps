<?php $__env->startSection('title', 'Modifier la séance'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div class="flex items-center gap-3">
        <a href="<?php echo e(route('admin.seances.index')); ?>"
           class="text-gray-500 hover:text-gray-700 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Modifier la séance</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                <?php echo e($seance->groupe->code); ?> — <?php echo e(ucfirst($seance->jour)); ?> <?php echo e($seance->heure_debut); ?> – <?php echo e($seance->heure_fin); ?>

            </p>
        </div>
    </div>

    
    <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
            <p class="text-sm font-semibold text-red-800 mb-1">Veuillez corriger les erreurs suivantes :</p>
            <ul class="list-disc list-inside space-y-0.5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="text-sm text-red-700"><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 flex items-start gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm text-blue-800">
            Les conflits (groupe, formateur, salle) sont vérifiés automatiquement.
        </p>
    </div>

    
    <div class="bg-white rounded-xl shadow p-6">
        <form action="<?php echo e(route('admin.seances.update', $seance)); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                
                <div>
                    <label for="groupe_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Groupe <span class="text-red-500">*</span>
                    </label>
                    <select id="groupe_id" name="groupe_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm <?php $__errorArgs = ['groupe_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">-- Choisir un groupe --</option>
                        <?php $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($groupe->id); ?>"
                                <?php echo e(old('groupe_id', $seance->groupe_id) == $groupe->id ? 'selected' : ''); ?>>
                                <?php echo e($groupe->code); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['groupe_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="formateur_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Formateur <span class="text-red-500">*</span>
                    </label>
                    <select id="formateur_id" name="formateur_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm <?php $__errorArgs = ['formateur_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">-- Choisir un formateur --</option>
                        <?php $__currentLoopData = $formateurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formateur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($formateur->id); ?>"
                                <?php echo e(old('formateur_id', $seance->formateur_id) == $formateur->id ? 'selected' : ''); ?>>
                                <?php echo e($formateur->prenom); ?> <?php echo e($formateur->nom); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['formateur_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="salle_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Salle <span class="text-red-500">*</span>
                    </label>
                    <select id="salle_id" name="salle_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm <?php $__errorArgs = ['salle_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">-- Choisir une salle --</option>
                        <?php $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($salle->id); ?>"
                                <?php echo e(old('salle_id', $seance->salle_id) == $salle->id ? 'selected' : ''); ?>>
                                <?php echo e($salle->code); ?> — <?php echo e($salle->type === 'SC' ? 'Salle de Cours' : ($salle->type === 'SM' ? 'Salle Multimédia' : $salle->type)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['salle_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="date_debut_semaine" class="block text-sm font-medium text-gray-700 mb-1">
                        Semaine du (choisir n'importe quelle date) <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="date_debut_semaine" name="date_debut_semaine"
                           value="<?php echo e(old('date_debut_semaine', optional($seance->date_debut_semaine)->toDateString())); ?>"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm <?php $__errorArgs = ['date_debut_semaine'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           required>
                    <?php $__errorArgs = ['date_debut_semaine'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="jour" class="block text-sm font-medium text-gray-700 mb-1">
                        Jour <span class="text-red-500">*</span>
                    </label>
                    <select id="jour" name="jour"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm <?php $__errorArgs = ['jour'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">-- Choisir un jour --</option>
                        <option value="lundi"    <?php echo e(old('jour', $seance->jour) === 'lundi'    ? 'selected' : ''); ?>>Lundi</option>
                        <option value="mardi"    <?php echo e(old('jour', $seance->jour) === 'mardi'    ? 'selected' : ''); ?>>Mardi</option>
                        <option value="mercredi" <?php echo e(old('jour', $seance->jour) === 'mercredi' ? 'selected' : ''); ?>>Mercredi</option>
                        <option value="jeudi"    <?php echo e(old('jour', $seance->jour) === 'jeudi'    ? 'selected' : ''); ?>>Jeudi</option>
                        <option value="vendredi" <?php echo e(old('jour', $seance->jour) === 'vendredi' ? 'selected' : ''); ?>>Vendredi</option>
                        <option value="samedi"   <?php echo e(old('jour', $seance->jour) === 'samedi'   ? 'selected' : ''); ?>>Samedi</option>
                    </select>
                    <?php $__errorArgs = ['jour'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="md:col-span-2">
                    <label for="creneau" class="block text-sm font-medium text-gray-700 mb-1">
                        Créneau horaire <span class="text-red-500">*</span>
                    </label>
                    <select id="creneau" name="creneau"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm <?php $__errorArgs = ['creneau'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">-- Choisir un créneau --</option>
                        <option value="1" <?php echo e(old('creneau', $seance->creneau) == '1' ? 'selected' : ''); ?>>Créneau 1 : 08:30 – 11:00</option>
                        <option value="2" <?php echo e(old('creneau', $seance->creneau) == '2' ? 'selected' : ''); ?>>Créneau 2 : 11:00 – 13:30</option>
                        <option value="3" <?php echo e(old('creneau', $seance->creneau) == '3' ? 'selected' : ''); ?>>Créneau 3 : 13:30 – 16:00</option>
                        <option value="4" <?php echo e(old('creneau', $seance->creneau) == '4' ? 'selected' : ''); ?>>Créneau 4 : 16:00 – 18:30</option>
                    </select>
                    <?php $__errorArgs = ['creneau'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="<?php echo e(route('admin.seances.index')); ?>"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/admin/seances/edit.blade.php ENDPATH**/ ?>