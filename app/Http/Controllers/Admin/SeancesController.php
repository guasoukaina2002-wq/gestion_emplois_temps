<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSeanceRequest;
use App\Http\Requests\UpdateSeanceRequest;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;

class SeancesController extends Controller
{
    /**
     * Display a listing of seances.
     */
    public function index()
    {
        $seances = Seance::with(['groupe', 'formateur', 'salle'])->paginate(20);

        return view('admin.seances.index', compact('seances'));
    }

    /**
     * Show the form for creating a new seance.
     */
    public function create()
    {
        $groupes    = Groupe::all();
        $formateurs = Formateur::all();
        $salles     = Salle::all();
        $jours      = Seance::getJours();
        $creneaux   = [1, 2, 3, 4];

        return view('admin.seances.create', compact('groupes', 'formateurs', 'salles', 'jours', 'creneaux'));
    }

    /**
     * Store a newly created seance.
     */
    public function store(StoreSeanceRequest $request)
    {
        $data = $request->validated();

        [$heureDebut, $heureFin] = Seance::getCreneauTimes((int) $data['creneau']);

        $data['heure_debut'] = $heureDebut;
        $data['heure_fin']   = $heureFin;
        $data['date_debut_semaine'] = \Carbon\Carbon::parse($data['date_debut_semaine'])->startOfWeek()->toDateString();

        Seance::create($data);

        return redirect()->route('admin.seances.index')
            ->with('success', 'Séance créée avec succès.');
    }

    /**
     * Show the form for editing the specified seance.
     */
    public function edit(Seance $seance)
    {
        $groupes    = Groupe::all();
        $formateurs = Formateur::all();
        $salles     = Salle::all();
        $jours      = Seance::getJours();
        $creneaux   = [1, 2, 3, 4];

        return view('admin.seances.edit', compact('seance', 'groupes', 'formateurs', 'salles', 'jours', 'creneaux'));
    }

    /**
     * Update the specified seance.
     */
    public function update(UpdateSeanceRequest $request, Seance $seance)
    {
        $data = $request->validated();

        [$heureDebut, $heureFin] = Seance::getCreneauTimes((int) $data['creneau']);

        $data['heure_debut'] = $heureDebut;
        $data['heure_fin']   = $heureFin;
        $data['date_debut_semaine'] = \Carbon\Carbon::parse($data['date_debut_semaine'])->startOfWeek()->toDateString();

        $seance->update($data);

        return redirect()->route('admin.seances.index')
            ->with('success', 'Séance mise à jour avec succès.');
    }

    /**
     * Remove the specified seance.
     */
    public function destroy(Seance $seance)
    {
        $seance->delete();

        return redirect()->route('admin.seances.index')
            ->with('success', 'Séance supprimée avec succès.');
    }
}
