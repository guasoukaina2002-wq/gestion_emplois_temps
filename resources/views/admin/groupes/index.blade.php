@extends('layouts.admin')

@section('title', 'Groupes')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Groupes</h1>
            <p class="text-sm text-gray-500 mt-1">Gestion des groupes de stagiaires</p>
        </div>
        <a href="{{ route('admin.groupes.create') }}"
           class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm inline-flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter un groupe
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table card --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        @if($groupes->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="font-medium">Aucun groupe.</p>
                <p class="text-xs mt-1">Commencez par ajouter un groupe.</p>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Code</th>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Filière</th>
                        <th class="text-left px-5 py-3 font-semibold uppercase tracking-wide text-xs">Année</th>
                        <th class="text-right px-5 py-3 font-semibold uppercase tracking-wide text-xs">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($groupes as $groupe)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $groupe->code }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $groupe->filiere->nom }}</td>
                            <td class="px-5 py-3">
                                @if($groupe->annee == 1)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        1ère Année
                                    </span>
                                @elseif($groupe->annee == 2)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        2ème Année
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ $groupe->annee }}ème Année
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.groupes.edit', $groupe) }}"
                                       class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 text-sm">
                                        Modifier
                                    </a>
                                    <form action="{{ route('admin.groupes.destroy', $groupe) }}" method="POST"
                                          onsubmit="return confirm('Supprimer ce groupe ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 text-white px-3 py-1.5 rounded text-xs hover:bg-red-700">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($groupes->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $groupes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
