<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Emplois du Temps OFPPT</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gradient-to-br from-blue-900 to-blue-700 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        
        <div class="bg-white rounded-t-2xl px-8 pt-8 pb-4 flex items-center justify-between">
            <img src="<?php echo e(asset('images/cmc-logo.png')); ?>" alt="CMC" class="h-14 object-contain">
            <div class="text-center">
                <p class="text-blue-800 font-bold text-sm">Gestion des Emplois du Temps</p>
                <p class="text-gray-400 text-xs">Pôle Digital & IA</p>
            </div>
            <img src="<?php echo e(asset('images/ofppt-logo.png')); ?>" alt="OFPPT" class="h-14 object-contain">
        </div>

        
        <div class="bg-white rounded-b-2xl shadow-2xl px-8 pb-8">
            <h2 class="text-2xl font-bold text-center text-blue-800 mb-6">Connexion</h2>

            <?php if($errors->any()): ?>
                <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg px-4 py-3 mb-4 text-sm">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="/login" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
                           placeholder="email@ofppt.ma">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" name="password" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
                           placeholder="••••••••">
                </div>
                <button type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg transition text-sm">
                    Se connecter
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                <a href="<?php echo e(route('home')); ?>" class="text-sm text-blue-600 hover:text-blue-800">
                    ← Voir les emplois du temps publics
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\gestion-emplois-du-temps (1)\gestion-emplois-du-temps\gestion-emplois-du-temps\resources\views/auth/login.blade.php ENDPATH**/ ?>