<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        // 1. Crear administrador fijo
        User::create([
            'name' => 'Administrador del Sistema',
            'email' => 'admin@sistema.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'specialty_id' => null, // El admin no necesita especialidad
            'phone' => '555-0000',
            'affiliation' => 'Administración',
            'name_afiliation' => 'Clínica Central SA',
            'email_verified_at' => now(),
        ]);

        // 2. Crear 10 médicos con especialidades reales (usando factory)
        User::factory()->count(10)->doctor()->create();
    }
}
