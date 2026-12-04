<?php

namespace Tests\Feature;

use App\Models\Commentaire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_administration_affiche_commentaires_avec_bouton(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $commentaire = Commentaire::factory()->create(['contenu' => 'Bravo']);

        $this->actingAs($admin)->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Bravo')
            ->assertSee(route('commentaires.destroy', $commentaire), false);
    }

    public function test_administration_supprime_commentaire(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $commentaire = Commentaire::factory()->create();

        $this->actingAs($admin)->from(route('admin.index'))
            ->delete(route('commentaires.destroy', $commentaire))
            ->assertRedirect(route('admin.index'));

        $this->assertDatabaseMissing('commentaires', ['id' => $commentaire->id]);
    }

    public function test_administration_refuse_membre(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_administration_non_connecte_redirige(): void
    {
        $this->get(route('admin.index'))
            ->assertRedirect(route('login'));
    }
}
