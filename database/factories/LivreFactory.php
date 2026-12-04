<?php

namespace Database\Factories;

use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Livre>
 */
class LivreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(4),
            'resume' => fake()->paragraph(),
            'genre' => fake()->word(),
            'auteur_id' => Auteur::factory(),
        ];
    }

    public function lu(): static
    {
        return $this->state(fn () => ['date_lecture' => now()]);
    }
}
