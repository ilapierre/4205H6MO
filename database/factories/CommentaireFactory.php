<?php

namespace Database\Factories;

use App\Models\Commentaire;
use App\Models\Livre;
use App\Models\Membre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Commentaire>
 */
class CommentaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'membre_id' => Membre::factory(),
            'livre_id' => Livre::factory(),
            'contenu' => fake()->paragraph(),
            'est_divulgation' => false,
        ];
    }

    /**
     * Indicate that the comment contains a spoiler.
     */
    public function divulgation(): static
    {
        return $this->state(fn (array $attributes) => [
            'est_divulgation' => true,
        ]);
    }
}
