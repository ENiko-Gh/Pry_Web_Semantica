<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            \Database\Seeders\SpecialtySeeder::class,
            \Database\Seeders\UserSeeder::class,
            \Database\Seeders\PatientSeeder::class,
        ]);
    }
}
