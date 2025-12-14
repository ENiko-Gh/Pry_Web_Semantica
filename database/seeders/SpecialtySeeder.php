<?php

namespace Database\Seeders;

use App\Models\Specialty;
use Illuminate\Database\Seeder;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {


        // Crear 7 especialidades usando la factory
        Specialty::factory()->count(7)->create();
    }
}
