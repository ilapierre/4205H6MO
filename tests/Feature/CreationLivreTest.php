<?php

namespace Tests\Feature;

use App\Models\Auteur;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationLivreTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_personne_connectee_peut_creer_un_livre(): void
    {
        // Préparer
        $user = User::factory()->create(['email_verified_at' => now()]);
        $auteur = Auteur::factory()->create();

        // Agir
        $response = $this->actingAs($user)->post(route('livres.store'), [
            'titre' => 'Livre testé',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
        ]);

        // Vérifier
        $response->assertRedirect();
        $this->assertDatabaseHas('livres', [
            'titre' => 'Livre testé',
            'user_id' => $user->id,
        ]);
    }

    public function test_un_titre_vide_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $auteur = Auteur::factory()->create();

        $this->actingAs($user)
            ->post(route('livres.store'), [
                'titre' => '',
                'genre' => 'Roman',
                'auteur_id' => $auteur->id,
            ])
            ->assertSessionHasErrors('titre');

        $this->assertDatabaseCount('livres', 0);
    }

    public function test_un_autre_compte_ne_peut_pas_modifier_livre(): void
    {
        $livre = Livre::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->put(route('livres.update', $livre), [
                'titre' => 'Tentative',
                'genre' => $livre->genre,
                'auteur_id' => $livre->auteur_id,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('livres', [
            'id' => $livre->id,
            'titre' => $livre->titre,
            'genre' => $livre->genre,
            'user_id' => $livre->user_id,
        ]);
    }

    public function test_la_liste_publique_affiche_un_livre(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('livres.index'))
            ->assertOk()
            ->assertSee($livre->titre);
    }

    public function test_une_personne_non_connectee_ne_peut_pas_creer_un_livre(): void
    {
        $auteur = Auteur::factory()->create();

        $this->post(route('livres.store'), [
            'titre' => 'Livre sans connexion',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('livres', 0);
    }
}
