<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use App\Models\Seance;

class DashboardController extends Controller
{
    /**
     * Display the formateur dashboard.
     */
    public function index()
    {
        $formateur = auth()->user()->formateur;

        if (! $formateur) {
            abort(403, 'Aucun profil formateur associé à votre compte.');
        }

        $seances = $formateur->seances()->with(['groupe', 'salle', 'formateur'])->get();

        $grid = $this->buildGrid($seances);

        $masseHoraire = $seances->count() * 2.5;

        $jours    = Seance::getJours();
        $creneaux = [1, 2, 3, 4];

        return view('formateur.dashboard', compact(
            'formateur',
            'seances',
            'grid',
            'masseHoraire',
            'jours',
            'creneaux'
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
