@extends('layouts.admin')

@section('title', 'Planning — '.$groupe->code)

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 shadow-sm pb-2">Planning du groupe: {{ $groupe->code }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ $groupe->filiere->nom }} — {{ $groupe->annee }}{{ $groupe->annee == 1 ? 'ère' : 'ème' }} Année</p>
        </div>
        <div class="mt-4 sm:mt-0 flex flex-col items-end gap-2">
            <form method="GET" class="flex items-center gap-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                <label for="week" class="text-sm font-medium text-gray-700">Semaine du :</label>
                <input type="date" name="week" id="week" value="{{ $week }}" class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
            </form>
            <div class="flex gap-2 mt-2">
                <a target="_blank" href="{{ route('admin.export.groupe', ['groupe' => $groupe->id, 'week' => $week]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                    Exporter PDF
                </a>
            <a href="{{ route('admin.seances.create') }}"
               class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Planifier une séance
            </a>
            </div>
        </div>
    </div>

    {{-- Calendar grid --}}
    @include('partials.calendar-grid', [
        'grid'     => $grid,
        'mode'     => 'groupe',
        'title'    => 'Groupe : ' . $groupe->code,
        'subtitle' => $groupe->filiere->nom . ' — ' . $groupe->annee . ($groupe->annee == 1 ? 'ère' : 'ème') . ' Année',
    ])
</div>
@endsection
