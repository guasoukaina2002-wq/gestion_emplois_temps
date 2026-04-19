<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Illuminate\Http\Request;

class PlanningController extends Controller
{
    /**
     * Show the planning filter form and optionally the selected groupe's planning.
     */
    public function index(Request $request)
    {
        $filieres = Filiere::all();
        $groupes  = null;
        $groupe   = null;
        $grid     = null;
        $jours    = Seance::getJours();
        $creneaux = [1, 2, 3, 4];

        $isOwnPlanning = false;

        if ($request->filled('filiere_id')) {
            $groupes = Groupe::where('filiere_id', $request->filiere_id)->get();
        }

        if ($request->filled('groupe_id')) {
            $groupe  = Groupe::with('filiere')->findOrFail($request->groupe_id);
            $seances = $groupe->seances()->with(['formateur', 'salle', 'groupe'])->get();
            $grid    = $this->buildGrid($seances);
        } else {
            // Default to formateur's own planning
            $formateur = auth()->user()->formateur;
            if ($formateur) {
                $seances = $formateur->seances()->with(['formateur', 'salle', 'groupe'])->get();
                $grid    = $this->buildGrid($seances);
                $isOwnPlanning = true;
            }
        }

        return view('formateur.planning', compact(
            'filieres',
            'groupes',
            'groupe',
            'grid',
            'isOwnPlanning',
            'formateur'
        ));
    }

    /**
     * Build a grid [jour][creneau] => Seance|null from a collection of seances.
     */
    private function buildGrid($seances): array
    {
        $jours = Seance::getJours();
        $grid  = [];

        foreach ($jours as $jour) {
            for ($c = 1; $c <= 4; $c++) {
                $grid[$jour][$c] = null;
            }
        }

        foreach ($seances as $seance) {
            $grid[$seance->jour][$seance->creneau] = $seance;
        }

        return $grid;
    }
}
