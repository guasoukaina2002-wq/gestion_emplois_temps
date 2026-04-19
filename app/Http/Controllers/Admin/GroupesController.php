<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGroupeRequest;
use App\Http\Requests\UpdateGroupeRequest;
use App\Models\Filiere;
use App\Models\Groupe;

class GroupesController extends Controller
{
    /**
     * Display a listing of groupes.
     */
    public function index()
    {
        $groupes = Groupe::with('filiere')->paginate(20);

        return view('admin.groupes.index', compact('groupes'));
    }

    /**
     * Show the form for creating a new groupe.
     */
    public function create()
    {
        $filieres = Filiere::orderBy('niveau')->orderBy('nom')->get();

        return view('admin.groupes.create', compact('filieres'));
    }

    /**
     * Store a newly created groupe.
     */
    public function store(StoreGroupeRequest $request)
    {
        Groupe::create($request->validated());

        return redirect()->route('admin.groupes.index')
            ->with('success', 'Groupe créé avec succès.');
    }

    /**
     * Show the form for editing the specified groupe.
     */
    public function edit(Groupe $groupe)
    {
        $groupe->load('filiere');
        $filieres = Filiere::all();

        return view('admin.groupes.edit', compact('groupe', 'filieres'));
    }

    /**
     * Update the specified groupe.
     */
    public function update(UpdateGroupeRequest $request, Groupe $groupe)
    {
        $groupe->update($request->validated());

        return redirect()->route('admin.groupes.index')
            ->with('success', 'Groupe mis à jour avec succès.');
    }

    /**
     * Remove the specified groupe.
     */
    public function destroy(Groupe $groupe)
    {
        if ($groupe->seances()->exists()) {
            return redirect()->route('admin.groupes.index')
                ->with('error', 'Impossible de supprimer ce groupe car il possède des séances planifiées.');
        }

        $groupe->delete();

        return redirect()->route('admin.groupes.index')
            ->with('success', 'Groupe supprimé avec succès.');
    }
}
