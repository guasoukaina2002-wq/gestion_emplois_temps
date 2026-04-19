<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Illuminate\Http\Request;

class PlanningController extends Controller
{
    /**
     * Show the public planning page.
     * Optionally load a groupe's planning grid when groupe_id is provided.
     */
    public function index(Request $request)
    {
        $filieres = Filiere::orderBy('niveau')->orderBy('nom')->get();
        $groupe   = null;
        $grid     = null;
        $groupes  = null;

        if ($request->filled('filiere_id')) {
            $groupes = Groupe::where('filiere_id', $request->filiere_id)->orderBy('code')->get();
        }

        if ($request->filled('groupe_id')) {
            $groupe  = Groupe::with('filiere')->find($request->groupe_id);
            if ($groupe) {
                $seances = $groupe->seances()->with(['formateur', 'salle', 'groupe'])->get();
                $grid    = $this->buildGrid($seances);
            }
        }

        return view('public.planning', compact('filieres', 'groupe', 'grid', 'groupes'));
    }

    /**
     * Return JSON list of groupes for a given filiere_id (for dependent select).
     */
    public function groupesByFiliere(Request $request)
    {
        $request->validate([
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
        ]);

        $groupes = Groupe::where('filiere_id', $request->filiere_id)
            ->orderBy('code')
            ->get(['id', 'code', 'annee']);

        return response()->json($groupes);
    }

    /**
     * Build a grid [jour][creneau] => Seance|null from a collection of seances.
     */
    private function buildGrid($seances): array
    {
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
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
