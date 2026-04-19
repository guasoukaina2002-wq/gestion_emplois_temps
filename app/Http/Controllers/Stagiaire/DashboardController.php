<?php

namespace App\Http\Controllers\Stagiaire;

use App\Http\Controllers\Controller;
use App\Models\Seance;

class DashboardController extends Controller
{
    public function index()
    {
        $user   = auth()->user();
        $groupe = $user->groupe;

        if (! $groupe) {
            abort(403, 'Aucun groupe associé à votre compte.');
        }

        $seances = $groupe->seances()->with(['formateur', 'salle', 'groupe'])->get();
        $grid    = $this->buildGrid($seances);

        return view('stagiaire.dashboard', compact('groupe', 'grid'));
    }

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
