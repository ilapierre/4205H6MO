<?php

namespace Database\Factories;

use App\Enums\StatutLivre;
use App\Models\Auteur;
use App\Models\Livre;
use App\Models\User;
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
            'user_id' => User::factory(),
            'statut' => StatutLivre::PROPOSE,
        ];
    }

    public function lu(): static
    {
        return $this->state(fn () => ['statut' => StatutLivre::LU]);
    }

    public function refuse(): static
    {
        return $this->state(fn () => ['statut' => StatutLivre::REFUSE]);
    }
}
