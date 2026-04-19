<?php

namespace Database\Seeders;

use App\Models\Formateur;
use Illuminate\Database\Seeder;

class FormateursSeeder extends Seeder
{
    public function run(): void
    {
        $formateurs = [
            [
                'matricule' => 'MAT001',
                'nom' => 'FRITET',
                'prenom' => 'Imane',
                'email' => 'i.fritet@ofppt.ma',
                'telephone' => '0661000001',
                'specialite' => 'Développement Web Full Stack',
            ],
            [
                'matricule' => 'MAT002',
                'nom' => 'GUELSA',
                'prenom' => 'Mouna',
                'email' => 'm.guelsa@ofppt.ma',
                'telephone' => '0661000002',
                'specialite' => 'Digital Design',
            ],
            [
                'matricule' => 'MAT003',
                'nom' => 'BENALI',
                'prenom' => 'Youssef',
                'email' => 'y.benali@ofppt.ma',
                'telephone' => '0661000003',
                'specialite' => 'Intelligence Artificielle',
            ],
            [
                'matricule' => 'MAT004',
                'nom' => 'ELHASSANI',
                'prenom' => 'Sara',
                'email' => 's.elhassani@ofppt.ma',
                'telephone' => '0661000004',
                'specialite' => 'Infrastructure Digitale',
            ],
            [
                'matricule' => 'MAT005',
                'nom' => 'OUALI',
                'prenom' => 'Karim',
                'email' => 'k.ouali@ofppt.ma',
                'telephone' => '0661000005',
                'specialite' => 'Développement Mobile',
            ],
        ];

        foreach ($formateurs as $data) {
            Formateur::create($data);
        }
    }
}
