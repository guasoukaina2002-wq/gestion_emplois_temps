@extends('layouts.admin')

@section('title', 'Planning par Formateur')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Planning par Formateur</h1>
        <p class="text-sm text-gray-500 mt-1">Consultez l'emploi du temps d'un formateur</p>
    </div>

    {{-- Selector card --}}
    <div class="bg-white rounded-xl shadow p-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">Sélectionner un formateur</label>
        <div class="flex items-center gap-3 max-w-xl">
            <select
                onchange="if(this.value) window.location='{{ url('admin/planning/formateur') }}/' + this.value"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                <option value="">-- Choisir un formateur --</option>
                @foreach($formateurs as $formateur)
                    <option value="{{ $formateur->id }}">
                        {{ strtoupper($formateur->nom) }} {{ $formateur->prenom }}
                        @if($formateur->specialite) — {{ $formateur->specialite }}@endif
                    </option>
                @endforeach
            </select>
        </div>
        <p class="text-xs text-gray-400 mt-2">Le planning s'affiche automatiquement après sélection.</p>
    </div>

    {{-- Formateurs list --}}
    @if($formateurs->isNotEmpty())
        @php
            $bySpecialite = $formateurs->groupBy(fn($f) => $f->specialite ?: 'Autre');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($bySpecialite as $specialite => $formateurList)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-700">{{ $specialite }}</h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach($formateurList as $formateur)
                            <li>
                                <a href="{{ route('admin.planning.formateur', $formateur->id) }}"
                                   class="flex items-center justify-between px-4 py-3 hover:bg-blue-50 transition-colors group">
                                    <div>
                                        <span class="font-medium text-gray-800 group-hover:text-blue-700 text-sm">
                                            {{ strtoupper($formateur->nom) }} {{ $formateur->prenom }}
                                        </span>
                                        <span class="block text-xs text-gray-400">{{ $formateur->matricule }}</span>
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
            <p class="font-medium">Aucun formateur disponible.</p>
        </div>
    @endif
</div>
@endsection
