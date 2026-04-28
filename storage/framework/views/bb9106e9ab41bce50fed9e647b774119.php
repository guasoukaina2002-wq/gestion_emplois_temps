<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Espace Formateur — Emplois du Temps'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="<?php echo e(asset('images/cmc-logo.png')); ?>" alt="CMC" class="h-10 object-contain">
                <span class="text-blue-800 font-bold text-lg">Espace Formateur</span>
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

    <nav class="bg-blue-800 text-white">
        <div class="px-6 py-2 flex items-center gap-6 text-sm">
            <a href="<?php echo e(route('formateur.dashboard')); ?>"
               class="py-1 <?php echo e(request()->routeIs('formateur.dashboard') ? 'border-b-2 border-white' : 'hover:text-blue-200'); ?> transition">
                Mon Emploi du Temps
            </a>
            <a href="<?php echo e(route('formateur.planning')); ?>"
               class="py-1 <?php echo e(request()->routeIs('formateur.planning') ? 'border-b-2 border-white' : 'hover:text-blue-200'); ?> transition">
                Planning des Groupes
            </a>
            <a href="<?php echo e(route('formateur.profile')); ?>"
               class="py-1 <?php echo e(request()->routeIs('formateur.profile') ? 'border-b-2 border-white' : 'hover:text-blue-200'); ?> transition">
                Mon Profil
            </a>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto px-4 py-6 w-full">
        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                <span><?php echo e(session('success')); ?></span>
                <button onclick="this.parentElement.remove()" class="font-bold">×</button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-blue-900 text-blue-200 text-center text-xs py-3">
        Cité des Métiers et des Compétences — Rabat · Salé · Kénitra &nbsp;|&nbsp; OFPPT &copy; <?php echo e(date('Y')); ?>

    </footer>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/layouts/formateur.blade.php ENDPATH**/ ?>