<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Emplois du Temps')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    {{-- Top bar --}}
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/cmc-logo.png') }}" alt="CMC" class="h-10 object-contain">
                <span class="text-blue-800 font-bold text-lg">Gestion des Emplois du Temps</span>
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

    <div class="flex flex-1">
        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-800 text-white flex-shrink-0 min-h-screen">
            <nav class="py-6">
                <div class="px-4 mb-6">
                    <span class="text-xs uppercase tracking-widest text-slate-400 font-semibold">Administration</span>
                </div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Tableau de bord', 'icon' => '📊'],
                        ['route' => 'admin.formateurs.index', 'label' => 'Formateurs', 'icon' => '👨‍🏫'],
                        ['route' => 'admin.salles.index', 'label' => 'Salles', 'icon' => '🏫'],
                        ['route' => 'admin.groupes.index', 'label' => 'Groupes', 'icon' => '👥'],
                        ['route' => 'admin.seances.index', 'label' => 'Séances', 'icon' => '📅'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                              {{ request()->routeIs($item['route']) ? 'bg-slate-700 border-l-4 border-blue-400' : '' }}">
                        <span>{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="px-4 mt-6 mb-3">
                    <span class="text-xs uppercase tracking-widest text-slate-400 font-semibold">Plannings</span>
                </div>
                <a href="{{ route('admin.planning.groupes') }}"
                   class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                          {{ request()->routeIs('admin.planning.groupe*') ? 'bg-slate-700 border-l-4 border-blue-400' : '' }}">
                    <span>📋</span> Par Groupe
                </a>
                <a href="{{ route('admin.planning.formateurs') }}"
                   class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                          {{ request()->routeIs('admin.planning.formateur*') ? 'bg-slate-700 border-l-4 border-blue-400' : '' }}">
                    <span>👤</span> Par Formateur
                </a>
                <a href="{{ route('admin.planning.salles') }}"
                   class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-slate-700 transition
                          {{ request()->routeIs('admin.planning.salle*') ? 'bg-slate-700 border-l-4 border-blue-400' : '' }}">
                    <span>🏛️</span> Par Salle
                </a>
            </nav>
        </aside>

        {{-- Main content --}}
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="font-bold text-green-700">×</button>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4 flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="font-bold text-red-700">×</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
