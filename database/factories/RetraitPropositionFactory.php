<?php

namespace Database\Factories;

use App\Models\Livre;
use App\Models\Membre;
use App\Models\RetraitProposition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RetraitProposition>
 */
class RetraitPropositionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'livre_id' => Livre::factory(),
            'admin_id' => Membre::factory()->admin(),
            'date_retrait' => fake()->dateTimeBetween('-1 month'),
            'raison' => fake()->sentence(),
        ];
    }
}
