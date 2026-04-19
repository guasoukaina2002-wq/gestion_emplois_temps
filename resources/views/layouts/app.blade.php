<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Emplois du Temps — OFPPT')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    {{-- Header --}}
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/cmc-logo.png') }}" alt="CMC Logo" class="h-12 object-contain">
            </div>
            <div class="text-center">
                <h1 class="text-lg font-bold text-blue-800">Gestion des Emplois du Temps</h1>
                <p class="text-xs text-gray-500">Pôle Digital & Intelligence Artificielle</p>
            </div>
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/ofppt-logo.png') }}" alt="OFPPT Logo" class="h-12 object-contain">
            </div>
        </div>
    </header>

    {{-- Nav --}}
    <nav class="bg-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-2 flex items-center gap-6 text-sm">
            <a href="{{ route('home') }}" class="hover:text-blue-200 transition">Accueil</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-200 transition">Tableau de bord</a>
                @elseif(auth()->user()->isFormateur())
                    <a href="{{ route('formateur.dashboard') }}" class="hover:text-blue-200 transition">Mon planning</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                    @csrf
                    <button type="submit" class="hover:text-blue-200 transition text-sm">Déconnexion</button>
                </form>
                <span class="text-blue-300 text-xs">{{ auth()->user()->name }}</span>
            @else
                <a href="{{ route('login') }}" class="ml-auto hover:text-blue-200 transition">Connexion</a>
            @endauth
        </div>
    </nav>

    {{-- Flash messages --}}
    <div class="max-w-7xl mx-auto px-4 pt-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-600 font-bold">×</button>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-600 font-bold">×</button>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <main class="flex-1 max-w-7xl mx-auto px-4 py-6 w-full">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-blue-900 text-blue-200 text-center text-xs py-3 mt-auto">
        Cité des Métiers et des Compétences — Rabat · Salé · Kénitra &nbsp;|&nbsp; OFPPT &copy; {{ date('Y') }}
    </footer>

</body>
</html>
