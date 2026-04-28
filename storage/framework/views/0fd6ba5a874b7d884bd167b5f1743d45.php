<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin — Emplois du Temps'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="<?php echo e(asset('images/cmc-logo.png')); ?>" alt="CMC" class="h-10 object-contain">
                <span class="text-blue-800 font-bold text-lg">Gestion des Emplois du Temps</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600"><?php echo e(auth()->user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="text-sm text-red-600 hover:text-red-800">Déconnexion</button>
                </form>
                <img src="<?php echo e(asset('images/ofppt-logo.png')); ?>" alt="OFPPT" class="h-10 object-contain">
            </div>
        </div>
    </header>

    <div class="flex flex-1">
        
        <aside class="w-64 bg-slate-800 text-white flex-shrink-0 min-h-screen">
            <nav class="py-6">
                <div class="px-4 mb-6">
                    <span class="text-xs uppercase tracking-widest text-slate-400 font-semibold">Administration</span>
                </div>

                <?php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Tableau de bord', 'icon' => '📊'],
                        ['route' => 'admin.formateurs.index', 'label' => 'Formateurs', 'icon' => '👨‍🏫'],
                        ['route' => 'admin.salles.index', 'label' => 'Salles', 'icon' => '🏫'],
                        ['route' => 'admin.groupes.index', 'label' => 'Groupes', 'icon' => '👥'],
                        ['route' => 'admin.seances.index', 'label' => 'Séances', 'icon' => '📅'],
                    ];
                ?>

                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($item['route'])); ?>"
                       class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                              <?php echo e(request()->routeIs($item['route']) ? 'bg-slate-700 border-l-4 border-blue-400' : ''); ?>">
                        <span><?php echo e($item['icon']); ?></span>
                        <?php echo e($item['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div class="px-4 mt-6 mb-3">
                    <span class="text-xs uppercase tracking-widest text-slate-400 font-semibold">Plannings</span>
                </div>
                <a href="<?php echo e(route('admin.planning.groupes')); ?>"
                   class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                          <?php echo e(request()->routeIs('admin.planning.groupe*') ? 'bg-slate-700 border-l-4 border-blue-400' : ''); ?>">
                    <span>📋</span> Par Groupe
                </a>
                <a href="<?php echo e(route('admin.planning.formateurs')); ?>"
                   class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                          <?php echo e(request()->routeIs('admin.planning.formateur*') ? 'bg-slate-700 border-l-4 border-blue-400' : ''); ?>">
                    <span>👤</span> Par Formateur
                </a>
                <a href="<?php echo e(route('admin.planning.salles')); ?>"
                   class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                          <?php echo e(request()->routeIs('admin.planning.salle*') ? 'bg-slate-700 border-l-4 border-blue-400' : ''); ?>">
                    <span>🏛️</span> Par Salle
                </a>
            </nav>
        </aside>

        
        <main class="flex-1 p-6">
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                    <span><?php echo e(session('success')); ?></span>
                    <button onclick="this.parentElement.remove()" class="font-bold text-green-700">×</button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                    <span><?php echo e(session('error')); ?></span>
                    <button onclick="this.parentElement.remove()" class="font-bold text-red-700">×</button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/layouts/admin.blade.php ENDPATH**/ ?>