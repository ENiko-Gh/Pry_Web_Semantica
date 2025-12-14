<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        // Solo incluimos 'name' y otros campos que haya agregado a la tabla 'doctors'.
        // Si su tabla solo tiene 'id', 'name', 'created_at' y 'updated_at', esto es suficiente.
        return [
            'name' => $this->faker->name(),
            // Si la tabla necesita 'email' (si ya lo agregó), inclúyalo:
            // 'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
