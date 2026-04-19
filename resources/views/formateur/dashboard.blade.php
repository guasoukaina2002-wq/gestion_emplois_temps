@extends('layouts.formateur')

@section('title', 'Mon Emploi du Temps')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Mon Emploi du Temps</h1>
                <p class="text-lg font-medium text-blue-700 mt-1">
                    {{ strtoupper($formateur->nom) }} {{ $formateur->prenom }}
                </p>
                @if($formateur->specialite)
                    <p class="text-sm text-gray-500 mt-0.5">{{ $formateur->specialite }}</p>
                @endif
            </div>
            <div class="text-right text-sm text-gray-500">
                <p>Matricule : <span class="font-medium text-gray-700">{{ $formateur->matricule }}</span></p>
                @if($formateur->email)
                    <p class="mt-0.5">{{ $formateur->email }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Check if there are any seances --}}
    @php
        $hasSeances = false;
        if(isset($grid)) {
            foreach($grid as $jour => $creneaux) {
                foreach($creneaux as $creneau => $seance) {
                    if($seance) { $hasSeances = true; break 2; }
                }
            }
        }
    @endphp

    @if(!isset($grid) || !$hasSeances)
        <div class="bg-white rounded-xl shadow p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-gray-500 font-medium">Aucune séance planifiée pour vous cette semaine.</p>
            <p class="text-sm text-gray-400 mt-1">Contactez l'administration pour plus d'informations.</p>
        </div>
    @else
        {{-- Calendar grid --}}
        @include('partials.calendar-grid', [
            'grid'     => $grid,
            'mode'     => 'formateur',
            'title'    => 'Formateur : ' . strtoupper($formateur->nom) . ' ' . $formateur->prenom,
            'subtitle' => 'Spécialité : ' . $formateur->specialite,
        ])
    @endif
</div>
@endsection
