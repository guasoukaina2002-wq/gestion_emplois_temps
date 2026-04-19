@extends('layouts.admin')

@section('title', 'Modifier la séance')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.seances.index') }}"
           class="text-gray-500 hover:text-gray-700 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Modifier la séance</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $seance->groupe->code }} — {{ ucfirst($seance->jour) }} {{ $seance->heure_debut }} – {{ $seance->heure_fin }}
            </p>
        </div>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
            <p class="text-sm font-semibold text-red-800 mb-1">Veuillez corriger les erreurs suivantes :</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li class="text-sm text-red-700">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Info note --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 flex items-start gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm text-blue-800">
            Les conflits (groupe, formateur, salle) sont vérifiés automatiquement.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.seances.update', $seance) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Groupe --}}
                <div>
                    <label for="groupe_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Groupe <span class="text-red-500">*</span>
                    </label>
                    <select id="groupe_id" name="groupe_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('groupe_id') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir un groupe --</option>
                        @foreach($groupes as $groupe)
                            <option value="{{ $groupe->id }}"
                                {{ old('groupe_id', $seance->groupe_id) == $groupe->id ? 'selected' : '' }}>
                                {{ $groupe->code }}
                            </option>
                        @endforeach
                    </select>
                    @error('groupe_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Formateur --}}
                <div>
                    <label for="formateur_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Formateur <span class="text-red-500">*</span>
                    </label>
                    <select id="formateur_id" name="formateur_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('formateur_id') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir un formateur --</option>
                        @foreach($formateurs as $formateur)
                            <option value="{{ $formateur->id }}"
                                {{ old('formateur_id', $seance->formateur_id) == $formateur->id ? 'selected' : '' }}>
                                {{ $formateur->prenom }} {{ $formateur->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('formateur_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Salle --}}
                <div>
                    <label for="salle_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Salle <span class="text-red-500">*</span>
                    </label>
                    <select id="salle_id" name="salle_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('salle_id') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir une salle --</option>
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}"
                                {{ old('salle_id', $seance->salle_id) == $salle->id ? 'selected' : '' }}>
                                {{ $salle->code }} — {{ $salle->type === 'SC' ? 'Salle de Cours' : ($salle->type === 'SM' ? 'Salle Multimédia' : $salle->type) }}
                            </option>
                        @endforeach
                    </select>
                    @error('salle_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jour --}}
                <div>
                    <label for="date_debut_semaine" class="block text-sm font-medium text-gray-700 mb-1">
                        Semaine du (choisir n'importe quelle date) <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="date_debut_semaine" name="date_debut_semaine"
                           value="{{ old('date_debut_semaine', optional($seance->date_debut_semaine)->toDateString()) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('date_debut_semaine') border-red-400 @enderror"
                           required>
                    @error('date_debut_semaine')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jour" class="block text-sm font-medium text-gray-700 mb-1">
                        Jour <span class="text-red-500">*</span>
                    </label>
                    <select id="jour" name="jour"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('jour') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir un jour --</option>
                        <option value="lundi"    {{ old('jour', $seance->jour) === 'lundi'    ? 'selected' : '' }}>Lundi</option>
                        <option value="mardi"    {{ old('jour', $seance->jour) === 'mardi'    ? 'selected' : '' }}>Mardi</option>
                        <option value="mercredi" {{ old('jour', $seance->jour) === 'mercredi' ? 'selected' : '' }}>Mercredi</option>
                        <option value="jeudi"    {{ old('jour', $seance->jour) === 'jeudi'    ? 'selected' : '' }}>Jeudi</option>
                        <option value="vendredi" {{ old('jour', $seance->jour) === 'vendredi' ? 'selected' : '' }}>Vendredi</option>
                        <option value="samedi"   {{ old('jour', $seance->jour) === 'samedi'   ? 'selected' : '' }}>Samedi</option>
                    </select>
                    @error('jour')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Créneau --}}
                <div class="md:col-span-2">
                    <label for="creneau" class="block text-sm font-medium text-gray-700 mb-1">
                        Créneau horaire <span class="text-red-500">*</span>
                    </label>
                    <select id="creneau" name="creneau"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('creneau') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir un créneau --</option>
                        <option value="1" {{ old('creneau', $seance->creneau) == '1' ? 'selected' : '' }}>Créneau 1 : 08:30 – 11:00</option>
                        <option value="2" {{ old('creneau', $seance->creneau) == '2' ? 'selected' : '' }}>Créneau 2 : 11:00 – 13:30</option>
                        <option value="3" {{ old('creneau', $seance->creneau) == '3' ? 'selected' : '' }}>Créneau 3 : 13:30 – 16:00</option>
                        <option value="4" {{ old('creneau', $seance->creneau) == '4' ? 'selected' : '' }}>Créneau 4 : 16:00 – 18:30</option>
                    </select>
                    @error('creneau')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.seances.index') }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
