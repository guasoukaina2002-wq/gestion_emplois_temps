@extends('layouts.admin')

@section('title', 'Modifier le groupe')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.groupes.index') }}"
           class="text-gray-500 hover:text-gray-700 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Modifier le groupe</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $groupe->code }} — {{ $groupe->filiere->nom }}</p>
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

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.groupes.update', $groupe) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Code --}}
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                        Code du groupe <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="code" name="code"
                           value="{{ old('code', $groupe->code) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('code') border-red-400 @enderror"
                           required>
                    @error('code')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Année --}}
                <div>
                    <label for="annee" class="block text-sm font-medium text-gray-700 mb-1">
                        Année <span class="text-red-500">*</span>
                    </label>
                    <select id="annee" name="annee"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('annee') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir l'année --</option>
                        <option value="1" {{ old('annee', $groupe->annee) == '1' ? 'selected' : '' }}>1ère Année</option>
                        <option value="2" {{ old('annee', $groupe->annee) == '2' ? 'selected' : '' }}>2ème Année</option>
                    </select>
                    @error('annee')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Filière --}}
                <div class="md:col-span-2">
                    <label for="filiere_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Filière <span class="text-red-500">*</span>
                    </label>
                    <select id="filiere_id" name="filiere_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm @error('filiere_id') border-red-400 @enderror"
                            required>
                        <option value="">-- Choisir une filière --</option>
                        @if($filieres->where('niveau', 1)->count() > 0)
                            <optgroup label="1ère Année">
                                @foreach($filieres->where('niveau', 1) as $f)
                                    <option value="{{ $f->id }}"
                                        {{ old('filiere_id', $groupe->filiere_id) == $f->id ? 'selected' : '' }}>
                                        {{ $f->nom }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if($filieres->where('niveau', 2)->count() > 0)
                            <optgroup label="2ème Année">
                                @foreach($filieres->where('niveau', 2) as $f)
                                    <option value="{{ $f->id }}"
                                        {{ old('filiere_id', $groupe->filiere_id) == $f->id ? 'selected' : '' }}>
                                        {{ $f->nom }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                    @error('filiere_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.groupes.index') }}"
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
