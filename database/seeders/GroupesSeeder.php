<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\Groupe;
use Illuminate\Database\Seeder;

class GroupesSeeder extends Seeder
{
    public function run(): void
    {
        // 1ère année groups
        $firstYear = [
            'Digital Design'            => ['DD101', 'DD102'],
            'Développement Digital'     => ['DEV101', 'DEV102'],
            'Intelligence Artificielle' => ['IA101', 'IA102'],
            'Infrastructure Digitale'   => ['INFRA101'],
        ];

        foreach ($firstYear as $filiereName => $codes) {
            $filiere = Filiere::where('nom', $filiereName)->where('niveau', 1)->first();
            if (!$filiere) continue;
            foreach ($codes as $code) {
                Groupe::create(['code' => $code, 'filiere_id' => $filiere->id, 'annee' => 1]);
            }
        }

        // 2ème année groups (options)
        $secondYear = [
            'Digital Design option UI Designer'                        => ['DDUI201', 'DDUI202'],
            'Digital Design option UX Designer'                        => ['DDUX201'],
            'Développement Digital option Applications Mobiles'        => ['DEVMOB201'],
            'Développement Digital option Web Full Stack'              => ['DEVOWFS201', 'DEVOWFS202', 'DEVOWFS204'],
            'Intelligence Artificielle option Assistant Data Analyst'  => ['IAADA201'],
            'Intelligence Artificielle option Développeur Chatbots'   => ['IACB201'],
            'Infrastructure Digitale option Cyber sécurité'            => ['INFCS201'],
            'Infrastructure Digitale option Systèmes et Réseaux'       => ['INFSR201'],
        ];

        foreach ($secondYear as $filiereName => $codes) {
            $filiere = Filiere::where('nom', $filiereName)->where('niveau', 2)->first();
            if (!$filiere) continue;
            foreach ($codes as $code) {
                Groupe::create(['code' => $code, 'filiere_id' => $filiere->id, 'annee' => 2]);
            }
        }
    }
}
