<?php

namespace Database\Seeders;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Database\Seeder;

class SeancesSeeder extends Seeder
{
    /**
     * Seed séances based on ET_Formateur.pdf (FRITET) + ET_Groupe.pdf (DEVOWFS202).
     *
     * FRITET (25h = 10 séances):
     *   Mardi    créneau 3&4 → g202 SM-03
     *   Mercredi créneau 1&2 → g204 SM-03
     *   Jeudi    créneau 1   → g202 SM-03  |  créneau 2 → g204 SM-04
     *   Vendredi créneau 3&4 → g204 SM-03
     *   Samedi   créneau 1&2 → g202 SM-03
     *
     * GUELSA (completes g202 to 30h):
     *   Lundi    créneau 1&2 → g202 SM-03
     *   Mercredi créneau 3&4 → g202 SM-03
     *   Vendredi créneau 1&2 → g202 SM-03
     *   Samedi   créneau 3&4 → g202 SM-03
     */
    public function run(): void
    {
        $fritet = Formateur::where('matricule', 'MAT001')->first();
        $guelsa = Formateur::where('matricule', 'MAT002')->first();
        $sm03   = Salle::where('code', 'SM-03')->first();
        $sm04   = Salle::where('code', 'SM-04')->first();
        $g202   = Groupe::where('code', 'DEVOWFS202')->first();
        $g204   = Groupe::where('code', 'DEVOWFS204')->first();

        if (! $fritet || ! $guelsa || ! $sm03 || ! $sm04 || ! $g202 || ! $g204) {
            return;
        }

        // FRITET schedule
        $this->make($g202, $fritet, $sm03, 'mardi', 3);
        $this->make($g202, $fritet, $sm03, 'mardi', 4);
        $this->make($g204, $fritet, $sm03, 'mercredi', 1);
        $this->make($g204, $fritet, $sm03, 'mercredi', 2);
        $this->make($g202, $fritet, $sm03, 'jeudi', 1);
        $this->make($g204, $fritet, $sm04, 'jeudi', 2);
        $this->make($g204, $fritet, $sm03, 'vendredi', 3);
        $this->make($g204, $fritet, $sm03, 'vendredi', 4);
        $this->make($g202, $fritet, $sm03, 'samedi', 1);
        $this->make($g202, $fritet, $sm03, 'samedi', 2);

        // GUELSA schedule
        $this->make($g202, $guelsa, $sm03, 'lundi', 1);
        $this->make($g202, $guelsa, $sm03, 'lundi', 2);
        $this->make($g202, $guelsa, $sm03, 'mercredi', 3);
        $this->make($g202, $guelsa, $sm03, 'mercredi', 4);
        $this->make($g202, $guelsa, $sm03, 'vendredi', 1);
        $this->make($g202, $guelsa, $sm03, 'vendredi', 2);
        $this->make($g202, $guelsa, $sm03, 'samedi', 3);
        $this->make($g202, $guelsa, $sm03, 'samedi', 4);
    }

    private function make(Groupe $groupe, Formateur $formateur, Salle $salle, string $jour, int $creneau): void
    {
        [$debut, $fin] = Seance::getCreneauTimes($creneau);
        Seance::create([
            'groupe_id'    => $groupe->id,
            'formateur_id' => $formateur->id,
            'salle_id'     => $salle->id,
            'jour'         => $jour,
            'creneau'      => $creneau,
            'heure_debut'  => $debut,
            'heure_fin'    => $fin,
        ]);
    }
}
