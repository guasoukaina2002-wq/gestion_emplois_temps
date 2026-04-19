<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Formateur — Emplois du Temps')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/cmc-logo.png') }}" alt="CMC" class="h-10 object-contain">
                <span class="text-blue-800 font-bold text-lg">Espace Formateur</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-600 hover:text-red-800">Déconnexion</button>
                </form>
                <img src="{{ asset('images/ofppt-logo.png') }}" alt="OFPPT" class="h-10 object-contain">
            </div>
        </div>
    </header>

    <nav class="bg-blue-800 text-white">
        <div class="px-6 py-2 flex items-center gap-6 text-sm">
            <a href="{{ route('formateur.dashboard') }}"
               class="py-1 {{ request()->routeIs('formateur.dashboard') ? 'border-b-2 border-white' : 'hover:text-blue-200' }} transition">
                Mon Emploi du Temps
            </a>
            <a href="{{ route('formateur.planning') }}"
               class="py-1 {{ request()->routeIs('formateur.planning') ? 'border-b-2 border-white' : 'hover:text-blue-200' }} transition">
                Planning des Groupes
            </a>
            <a href="{{ route('formateur.profile') }}"
               class="py-1 {{ request()->routeIs('formateur.profile') ? 'border-b-2 border-white' : 'hover:text-blue-200' }} transition">
                Mon Profil
            </a>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto px-4 py-6 w-full">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">×</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-blue-900 text-blue-200 text-center text-xs py-3">
        Cité des Métiers et des Compétences — Rabat · Salé · Kénitra &nbsp;|&nbsp; OFPPT &copy; {{ date('Y') }}
    </footer>

</body>
</html>
