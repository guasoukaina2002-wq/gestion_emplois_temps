<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFormateurRequest;
use App\Http\Requests\UpdateFormateurRequest;
use App\Models\Formateur;

class FormateursController extends Controller
{
    /**
     * Display a listing of formateurs.
     */
    public function index()
    {
        $formateurs = Formateur::paginate(15);

        return view('admin.formateurs.index', compact('formateurs'));
    }

    /**
     * Show the form for creating a new formateur.
     */
    public function create()
    {
        return view('admin.formateurs.create');
    }

    /**
     * Store a newly created formateur.
     */
    public function store(StoreFormateurRequest $request)
    {
        Formateur::create($request->validated());

        return redirect()->route('admin.formateurs.index')
            ->with('success', 'Formateur créé avec succès.');
    }

    /**
     * Show the form for editing the specified formateur.
     */
    public function edit(Formateur $formateur)
    {
        return view('admin.formateurs.edit', compact('formateur'));
    }

    /**
     * Update the specified formateur.
     */
    public function update(UpdateFormateurRequest $request, Formateur $formateur)
    {
        $formateur->update($request->validated());

        return redirect()->route('admin.formateurs.index')
            ->with('success', 'Formateur mis à jour avec succès.');
    }

    /**
     * Remove the specified formateur.
     */
    public function destroy(Formateur $formateur)
    {
        if ($formateur->seances()->exists()) {
            return redirect()->route('admin.formateurs.index')
                ->with('error', 'Impossible de supprimer ce formateur car il est assigné à des séances.');
        }

        // Optionally delete the associated user account
        if ($formateur->user) {
            $formateur->user->delete();
        }

        $formateur->delete();

        return redirect()->route('admin.formateurs.index')
            ->with('success', 'Formateur supprimé avec succès.');
    }
}
