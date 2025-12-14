<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SpecialtyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->text(20), // Nombre único ilimitado
            'description' => $this->faker->sentence(),
        ];
    }
}
