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
        $user = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MANAGER]);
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
        ]);
    }

    public function test_un_titre_vide_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MANAGER]);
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

    public function test_un_membre_ne_peut_pas_creer_un_livre(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $auteur = Auteur::factory()->create();

        $this->actingAs($user)
            ->post(route('livres.store'), [
                'titre' => 'Livre refuse',
                'genre' => 'Roman',
                'auteur_id' => $auteur->id,
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('livres.create'))
            ->assertForbidden();

        $this->assertDatabaseCount('livres', 0);
    }

    public function test_l_option_ajouter_un_livre_est_visible_seulement_pour_un_administrateur(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]))
            ->get(route('livres.index'))
            ->assertSee(route('livres.create'), false);

        $this->actingAs(User::factory()->create())
            ->get(route('livres.index'))
            ->assertDontSee(route('livres.create'), false);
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
        ]);
    }

    public function test_la_liste_publique_affiche_un_livre(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('livres.index'))
            ->assertOk()
            ->assertSee($livre->titre);
    }

    public function test_livres_liste_affiche_informations(): void
    {
        $livre = Livre::factory()->create([
            'genre' => 'Science-fiction',
            'resume' => 'Un resume complet.',
        ]);

        $this->get(route('livres.index'))
            ->assertOk()
            ->assertSee($livre->auteur->nom)
            ->assertSee('Science-fiction')
            ->assertSee('Un resume complet.');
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
