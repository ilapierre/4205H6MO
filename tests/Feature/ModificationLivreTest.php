<?php

namespace Tests\Feature;

use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModificationLivreTest extends TestCase
{
    use RefreshDatabase;

    public function test_modification_formulaire_prerempli(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create(['titre' => 'Roman', 'resume' => 'Resume', 'genre' => 'Aventure']);

        $this->actingAs($admin)->get(route('livres.edit', $livre))
            ->assertOk()
            ->assertSee('value="Roman"', false)
            ->assertSee('Resume')
            ->assertSee('value="Aventure"', false);
    }

    public function test_modification_enregistree(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create();

        $this->actingAs($admin)->put(route('livres.update', $livre), [
            'titre' => 'Nouveau',
            'resume' => 'Nouveau resume',
            'genre' => $livre->genre,
            'auteur_id' => $livre->auteur_id,
        ])->assertRedirect(route('livres.show', $livre));

        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'titre' => 'Nouveau', 'resume' => 'Nouveau resume']);
    }

    public function test_modification_titre_vide_refusee(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create();

        $this->actingAs($admin)->put(route('livres.update', $livre), [
            'titre' => '',
            'resume' => 'Resume',
            'genre' => $livre->genre,
            'auteur_id' => $livre->auteur_id,
        ])->assertSessionHasErrors('titre');

        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'titre' => $livre->titre]);
    }

    public function test_modification_genre_vide_refusee(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create();

        $this->actingAs($admin)->put(route('livres.update', $livre), [
            'titre' => 'Nouveau',
            'resume' => 'Resume',
            'genre' => '',
            'auteur_id' => $livre->auteur_id,
        ])->assertSessionHasErrors('genre');

        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'titre' => $livre->titre]);
    }

    public function test_modification_refusee_membre(): void
    {
        $membre = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($membre)->get(route('livres.edit', $livre))
            ->assertForbidden();

        $this->actingAs($membre)->put(route('livres.update', $livre), [
            'titre' => 'Nouveau',
            'resume' => 'Resume',
            'genre' => $livre->genre,
            'auteur_id' => $livre->auteur_id,
        ])->assertForbidden();

        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'titre' => $livre->titre]);
    }

    public function test_modification_non_connecte_redirige(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('livres.edit', $livre))
            ->assertRedirect(route('login'));
    }

    public function test_modification_bouton_selon_role(): void
    {
        $livre = Livre::factory()->create();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]))
            ->get(route('livres.show', $livre))
            ->assertSee(route('livres.edit', $livre), false)
            ->assertSee(__('interface.edit_book'));

        $this->actingAs(User::factory()->create())->get(route('livres.show', $livre))
            ->assertDontSee(route('livres.edit', $livre), false)
            ->assertDontSee(__('interface.edit_book'));
    }
}
