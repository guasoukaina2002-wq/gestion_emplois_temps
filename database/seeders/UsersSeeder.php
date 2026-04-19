<?php

namespace Database\Seeders;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@ofppt.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Formateur users — linked to formateurs records
        $formateurAccounts = [
            ['email' => 'i.fritet@ofppt.ma', 'name' => 'Imane FRITET'],
            ['email' => 'm.guelsa@ofppt.ma', 'name' => 'Mouna GUELSA'],
            ['email' => 'y.benali@ofppt.ma', 'name' => 'Youssef BENALI'],
        ];

        foreach ($formateurAccounts as $account) {
            $formateur = Formateur::where('email', $account['email'])->first();
            if ($formateur) {
                User::create([
                    'name'         => $account['name'],
                    'email'        => $account['email'],
                    'password'     => Hash::make('password'),
                    'role'         => 'formateur',
                    'formateur_id' => $formateur->id,
                ]);
            }
        }

        // Sample stagiaire user
        $groupe = Groupe::where('code', 'DEVOWFS202')->first();
        User::create([
            'name'      => 'Stagiaire Test',
            'email'     => 'stagiaire@ofppt.ma',
            'password'  => Hash::make('password'),
            'role'      => 'stagiaire',
            'groupe_id' => $groupe?->id,
        ]);
    }
}
