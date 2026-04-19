<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Support\Collection;

class PlanningController extends Controller
{
    /**
     * Build a grid [jour][creneau] => Seance|null from a collection of seances.
     *
     * @param  Collection  $seances
     * @param  string      $mode  'groupe' | 'formateur' | 'salle'
     */
    private function buildGrid(Collection $seances, string $mode = 'groupe'): array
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

    /**
     * Get the Monday of the selected week (or current week by default).
     */
    private function getWeekMonday(?string $week = null): string
    {
        if ($week) {
            return \Carbon\Carbon::parse($week)->startOfWeek()->toDateString();
        }
        return now()->startOfWeek()->toDateString();
    }

    /**
     * Show the planning selection page for groupes.
     */
    public function groupesList()
    {
        $groupes = Groupe::with('filiere')->get();

        return view('admin.planning.groupes', compact('groupes'));
    }

    /**
     * Show the planning for a specific groupe.
     */
    public function groupe(Groupe $groupe)
    {
        $week = $this->getWeekMonday(request('week'));

        $seances = $groupe->seances()
            ->where('date_debut_semaine', $week)
            ->with(['formateur', 'salle', 'groupe'])
            ->get();

        $grid    = $this->buildGrid($seances, 'groupe');
        $jours   = Seance::getJours();
        $creneaux = [1, 2, 3, 4];

        return view('admin.planning.groupe', compact('groupe', 'grid', 'jours', 'creneaux', 'week'));
    }

    /**
     * Show the planning selection page for formateurs.
     */
    public function formateursList()
    {
        $formateurs = Formateur::all();

        return view('admin.planning.formateurs', compact('formateurs'));
    }

    /**
     * Show the planning for a specific formateur.
     */
    public function formateur(Formateur $formateur)
    {
        $week = $this->getWeekMonday(request('week'));

        $seances  = $formateur->seances()
            ->where('date_debut_semaine', $week)
            ->with(['groupe', 'salle', 'formateur'])
            ->get();

        $grid     = $this->buildGrid($seances, 'formateur');
        $jours    = Seance::getJours();
        $creneaux = [1, 2, 3, 4];

        return view('admin.planning.formateur', compact('formateur', 'grid', 'jours', 'creneaux', 'week'));
    }

    /**
     * Show the planning selection page for salles.
     */
    public function sallesList()
    {
        $salles = Salle::all();

        return view('admin.planning.salles', compact('salles'));
    }

    /**
     * Show the planning for a specific salle.
     */
    public function salle(Salle $salle)
    {
        $week = $this->getWeekMonday(request('week'));

        $seances  = $salle->seances()
            ->where('date_debut_semaine', $week)
            ->with(['groupe', 'formateur', 'salle'])
            ->get();

        $grid     = $this->buildGrid($seances, 'salle');
        $jours    = Seance::getJours();
        $creneaux = [1, 2, 3, 4];

        return view('admin.planning.salle', compact('salle', 'grid', 'jours', 'creneaux', 'week'));
    }
}
