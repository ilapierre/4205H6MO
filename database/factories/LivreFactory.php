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
            'titre' => rtrim(fake()->sentence(fake()->numberBetween(1, 5)), '.'),
            'resume' => fake()->optional()->paragraph(),
            'genre' => fake()->randomElement([
                'Roman', 'Science-fiction', 'Fantastique', 'Policier',
                'Biographie', 'Essai', 'Poésie', 'Historique',
            ]),
            'auteur_id' => Auteur::factory(),
            'statut' => 'propose',
            'date_lecture' => null,
        ];
    }

    /**
     * Indicate that the book is approved, with a reading date.
     */
    public function approuve(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'approuve',
            'date_lecture' => fake()->dateTimeBetween('-6 months', '+6 months'),
        ]);
    }

    /**
     * Indicate that the book is refused.
     */
    public function refuse(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'refuse',
        ]);
    }
}
