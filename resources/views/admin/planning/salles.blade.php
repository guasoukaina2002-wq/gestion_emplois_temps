@extends('layouts.admin')

@section('title', 'Planning par Salle')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Planning par Salle</h1>
        <p class="text-sm text-gray-500 mt-1">Consultez l'occupation d'une salle de formation</p>
    </div>

    {{-- Selector card --}}
    <div class="bg-white rounded-xl shadow p-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">Sélectionner une salle</label>
        <div class="flex items-center gap-3 max-w-xl">
            <select
                onchange="if(this.value) window.location='{{ url('admin/planning/salle') }}/' + this.value"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                <option value="">-- Choisir une salle --</option>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}">
                        {{ $salle->code }} — {{ $salle->type === 'SC' ? 'Salle de Cours' : ($salle->type === 'SM' ? 'Salle Multimédia' : $salle->type) }}
                        @if($salle->capacite) ({{ $salle->capacite }} places)@endif
                    </option>
                @endforeach
            </select>
        </div>
        <p class="text-xs text-gray-400 mt-2">Le planning s'affiche automatiquement après sélection.</p>
    </div>

    {{-- Salles list grouped by type --}}
    @if($salles->isNotEmpty())
        @php
            $sallesParType = $salles->groupBy('type');
            $typeLabels = ['SC' => 'Salles de Cours', 'SM' => 'Salles Multimédia'];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($sallesParType as $type => $salleList)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-100 flex items-center gap-2">
                        @if($type === 'SC')
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        @elseif($type === 'SM')
                            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                        @endif
                        <h3 class="text-sm font-semibold text-gray-700">
                            {{ $typeLabels[$type] ?? $type }}
                        </h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach($salleList as $salle)
                            <li>
                                <a href="{{ route('admin.planning.salle', $salle->id) }}"
                                   class="flex items-center justify-between px-4 py-3 hover:bg-blue-50 transition-colors group">
                                    <div>
                                        <span class="font-medium text-gray-800 group-hover:text-blue-700 text-sm">
                                            {{ $salle->code }}
                                        </span>
                                        @if($salle->capacite)
                                            <span class="ml-2 text-xs text-gray-400">{{ $salle->capacite }} places</span>
                                        @endif
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow p-10 text-center text-gray-400">
            <p class="font-medium">Aucune salle disponible.</p>
        </div>
    @endif
</div>
@endsection
