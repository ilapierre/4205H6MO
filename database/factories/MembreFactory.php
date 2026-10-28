<?php

namespace Database\Factories;

use App\Models\Membre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Membre>
 */
class MembreFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $motDePasse;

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
            'mot_de_passe' => static::$motDePasse ??= Hash::make('password'),
            'est_admin' => false,
        ];
    }

    /**
     * Indicate that the member is an administrator.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'est_admin' => true,
        ]);
    }
}
