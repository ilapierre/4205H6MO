<?php

namespace Database\Factories;

use App\Models\Membre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Membre>
 */
class MembreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->name(),
            'courriel' => fake()->unique()->safeEmail(),
            'mot_de_passe' => 'password',
            'est_admin' => false,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['est_admin' => true]);
    }
}
