<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Specialty; // 

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => 'medico',
            'specialty_id' => Specialty::factory(), //  Relación real, no texto
            'phone' => fake()->phoneNumber(),
            'affiliation' => fake()->word(),
            'name_afiliation' => fake()->company(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    // Métodos auxiliares para roles (ya existen, solo se mantienen)
    public function doctor(): static
    {
        return $this->state(fn() => ['role' => 'medico']);
    }

    public function admin(): static
    {
        return $this->state(fn() => ['role' => 'admin']);
    }
}
