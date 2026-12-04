<?php

namespace Tests\Feature;

use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuppressionLivreTest extends TestCase
{
    use RefreshDatabase;

    public function test_suppression_admin(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create();

        $this->actingAs($admin)->delete(route('livres.destroy', $livre))
            ->assertRedirect(route('livres.index'));

        $this->assertDatabaseMissing('livres', ['id' => $livre->id]);
    }

    public function test_suppression_refusee_membre(): void
    {
        $livre = Livre::factory()->create();

        $this->actingAs(User::factory()->create())->delete(route('livres.destroy', $livre))
            ->assertForbidden();

        $this->assertDatabaseHas('livres', ['id' => $livre->id]);
    }

    public function test_suppression_non_connecte_redirige(): void
    {
        $livre = Livre::factory()->create();

        $this->delete(route('livres.destroy', $livre))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('livres', ['id' => $livre->id]);
    }

    public function test_suppression_bouton_selon_role(): void
    {
        $livre = Livre::factory()->create();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]))
            ->get(route('livres.show', $livre))
            ->assertSee(__('interface.management'))
            ->assertSee(__('interface.delete_book'));

        $this->actingAs(User::factory()->create())->get(route('livres.show', $livre))
            ->assertDontSee(__('interface.management'))
            ->assertDontSee(__('interface.delete_book'));
    }
}
