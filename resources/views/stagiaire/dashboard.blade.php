@extends('layouts.stagiaire')

@section('title', 'Mon Emploi du Temps')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Mon Emploi du Temps</h1>
                <p class="text-lg font-medium text-green-700 mt-1">
                    Groupe : <span class="font-bold">{{ $groupe->code }}</span>
                </p>
                @if($groupe->filiere)
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ $groupe->filiere->nom }} — {{ $groupe->annee }}ème Année
                    </p>
                @endif
            </div>
            <div class="text-right text-sm text-gray-500">
                <p>Année de formation : <span class="font-medium text-gray-700">2025 / 2026</span></p>
            </div>
        </div>
    </div>

    {{-- Check if there are any seances --}}
    @php
        $hasSeances = false;
        foreach($grid as $creneaux) {
            foreach($creneaux as $seance) {
                if($seance) { $hasSeances = true; break 2; }
            }
        }
    @endphp

    @if(!$hasSeances)
        <div class="bg-white rounded-xl shadow p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-gray-500 font-medium">Aucune séance planifiée pour votre groupe cette semaine.</p>
            <p class="text-sm text-gray-400 mt-1">Contactez l'administration pour plus d'informations.</p>
        </div>
    @else
        @include('partials.calendar-grid', [
            'grid'     => $grid,
            'mode'     => 'groupe',
            'title'    => 'Groupe : ' . $groupe->code,
            'subtitle' => ($groupe->filiere->nom ?? '') . ' — ' . $groupe->annee . 'ème Année',
        ])
    @endif

</div>
@endsection
