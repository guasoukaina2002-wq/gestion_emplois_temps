<?php

namespace App\Http\Controllers;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfExportController extends Controller
{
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

    private function getWeekMonday(?string $week = null): string
    {
        if ($week) {
            return \Carbon\Carbon::parse($week)->startOfWeek()->toDateString();
        }
        return now()->startOfWeek()->toDateString();
    }

    public function exportGroupe(Groupe $groupe)
    {
        $week = $this->getWeekMonday(request('week'));
        $groupe->load('filiere');
        $seances = $groupe->seances()->where('date_debut_semaine', $week)->with(['formateur', 'salle', 'groupe'])->get();
        $grid    = $this->buildGrid($seances);
        $jours   = Seance::getJours();

        // Calculate hours (each session is 2h30 = 2.5h)
        $totalHours = $seances->count() * 2.5;

        // Convert logos to base64 to ensure they load properly in dompdf
        $cmcLogo = base64_encode(file_get_contents(public_path('images/cmc-logo.png')));
        $ofpptLogo = base64_encode(file_get_contents(public_path('images/ofppt-logo.png')));

        $pdf = Pdf::loadView('pdf.timetable', [
            'type'       => 'groupe',
            'titre'      => 'Groupe : ' . $groupe->code,
            'grid'       => $grid,
            'jours'      => $jours,
            'totalHours' => $totalHours,
            'cmcLogo'    => $cmcLogo,
            'ofpptLogo'  => $ofpptLogo,
            'annee'      => '2025 / 2026',
            'weekDisplay'=> 'Semaine du ' . \Carbon\Carbon::parse($week)->format('d/m/Y') . ' au ' . \Carbon\Carbon::parse($week)->addDays(5)->format('d/m/Y')
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Emploi_du_Temps_' . $groupe->code . '.pdf');
    }

    public function exportFormateur(Formateur $formateur)
    {
        $week = $this->getWeekMonday(request('week'));
        $seances = $formateur->seances()->where('date_debut_semaine', $week)->with(['groupe', 'salle', 'formateur'])->get();
        $grid    = $this->buildGrid($seances);
        $jours   = Seance::getJours();

        $totalHours = $seances->count() * 2.5;

        $cmcLogo = base64_encode(file_get_contents(public_path('images/cmc-logo.png')));
        $ofpptLogo = base64_encode(file_get_contents(public_path('images/ofppt-logo.png')));

        $pdf = Pdf::loadView('pdf.timetable', [
            'type'       => 'formateur',
            'titre'      => 'Nom du Formateur : ' . strtoupper($formateur->nom) . ' ' . strtoupper($formateur->prenom),
            'grid'       => $grid,
            'jours'      => $jours,
            'totalHours' => $totalHours,
            'cmcLogo'    => $cmcLogo,
            'ofpptLogo'  => $ofpptLogo,
            'annee'      => '2025 / 2026',
            'weekDisplay'=> 'Semaine du ' . \Carbon\Carbon::parse($week)->format('d/m/Y') . ' au ' . \Carbon\Carbon::parse($week)->addDays(5)->format('d/m/Y')
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Emploi_du_Temps_' . $formateur->nom . '_' . $formateur->prenom . '.pdf');
    }

    public function exportSalle(Salle $salle)
    {
        $week = $this->getWeekMonday(request('week'));
        $seances = $salle->seances()->where('date_debut_semaine', $week)->with(['groupe', 'formateur', 'salle'])->get();
        $grid    = $this->buildGrid($seances);
        $jours   = Seance::getJours();

        $totalHours = $seances->count() * 2.5;

        $cmcLogo = base64_encode(file_get_contents(public_path('images/cmc-logo.png')));
        $ofpptLogo = base64_encode(file_get_contents(public_path('images/ofppt-logo.png')));

        $pdf = Pdf::loadView('pdf.timetable', [
            'type'       => 'salle',
            'titre'      => 'Salle : ' . $salle->code,
            'grid'       => $grid,
            'jours'      => $jours,
            'totalHours' => $totalHours,
            'cmcLogo'    => $cmcLogo,
            'ofpptLogo'  => $ofpptLogo,
            'annee'      => '2025 / 2026',
            'weekDisplay'=> 'Semaine du ' . \Carbon\Carbon::parse($week)->format('d/m/Y') . ' au ' . \Carbon\Carbon::parse($week)->addDays(5)->format('d/m/Y')
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Emploi_du_Temps_' . $salle->code . '.pdf');
    }
}
