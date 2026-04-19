<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalleRequest;
use App\Http\Requests\UpdateSalleRequest;
use App\Models\Salle;

class SallesController extends Controller
{
    /**
     * Display a listing of salles.
     */
    public function index()
    {
        $salles = Salle::paginate(20);

        return view('admin.salles.index', compact('salles'));
    }

    /**
     * Show the form for creating a new salle.
     */
    public function create()
    {
        return view('admin.salles.create');
    }

    /**
     * Store a newly created salle.
     */
    public function store(StoreSalleRequest $request)
    {
        Salle::create($request->validated());

        return redirect()->route('admin.salles.index')
            ->with('success', 'Salle créée avec succès.');
    }

    /**
     * Show the form for editing the specified salle.
     */
    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', compact('salle'));
    }

    /**
     * Update the specified salle.
     */
    public function update(UpdateSalleRequest $request, Salle $salle)
    {
        $salle->update($request->validated());

        return redirect()->route('admin.salles.index')
            ->with('success', 'Salle mise à jour avec succès.');
    }

    /**
     * Remove the specified salle.
     */
    public function destroy(Salle $salle)
    {
        if ($salle->seances()->exists()) {
            return redirect()->route('admin.salles.index')
                ->with('error', 'Impossible de supprimer cette salle car elle est utilisée dans des séances.');
        }

        $salle->delete();

        return redirect()->route('admin.salles.index')
            ->with('success', 'Salle supprimée avec succès.');
    }
}
