<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FilieresSeeder extends Seeder
{
    public function run(): void
    {
        // 1ère année filières (niveau 1, no parent)
        $firstYear = [
            'Digital Design',
            'Développement Digital',
            'Intelligence Artificielle',
            'Infrastructure Digitale',
        ];

        foreach ($firstYear as $nom) {
            Filiere::create(['nom' => $nom, 'niveau' => 1, 'parent_id' => null]);
        }

        // 2ème année options (niveau 2, linked to parent)
        $secondYear = [
            'Digital Design' => [
                'Digital Design option UI Designer',
                'Digital Design option UX Designer',
            ],
            'Développement Digital' => [
                'Développement Digital option Applications Mobiles',
                'Développement Digital option Web Full Stack',
            ],
            'Intelligence Artificielle' => [
                'Intelligence Artificielle option Assistant Data Analyst',
                'Intelligence Artificielle option Développeur Chatbots',
            ],
            'Infrastructure Digitale' => [
                'Infrastructure Digitale option Cyber sécurité',
                'Infrastructure Digitale option Systèmes et Réseaux',
            ],
        ];

        foreach ($secondYear as $parentNom => $options) {
            $parent = Filiere::where('nom', $parentNom)->first();
            foreach ($options as $nom) {
                Filiere::create(['nom' => $nom, 'niveau' => 2, 'parent_id' => $parent->id]);
            }
        }
    }
}
