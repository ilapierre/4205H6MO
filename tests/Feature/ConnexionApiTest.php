<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConnexionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_connexion_api_retourne_jeton(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token']);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_connexion_api_mauvais_mot_de_passe_422(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_connexion_api_limitee_429(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 6) as $tentative) {
            $this->postJson('/api/login', ['email' => $user->email, 'password' => 'incorrect'])
                ->assertStatus(422);
        }

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertStatus(429);
    }

    public function test_deconnexion_api_revoque_jeton(): void
    {
        $user = User::factory()->create();

        $this->withToken($user->createToken('api')->plainTextToken)->postJson('/api/logout')
            ->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_deconnexion_api_sans_jeton_401(): void
    {
        $this->postJson('/api/logout')
            ->assertUnauthorized();
    }
}
