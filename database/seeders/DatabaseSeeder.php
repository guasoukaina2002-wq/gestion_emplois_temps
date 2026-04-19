<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FilieresSeeder::class,
            SallesSeeder::class,
            FormateursSeeder::class,
            GroupesSeeder::class,
            UsersSeeder::class,
            SeancesSeeder::class,
        ]);
    }
}
