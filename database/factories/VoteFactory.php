<?php

namespace Database\Factories;

use App\Models\Livre;
use App\Models\Membre;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vote>
 */
class VoteFactory extends Factory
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
            'date_vote' => fake()->dateTimeBetween('-1 month'),
        ];
    }
}
