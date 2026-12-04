<?php

namespace Tests\Feature;

use App\Models\Auteur;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LivreApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_exclut_les_livres_lus(): void
    {
        Livre::factory()->create(['titre' => 'Livre public']);
        Livre::factory()->lu()->create(['titre' => 'Livre lu']);

        $this->getJson('/api/livres')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.titre', 'Livre public')
            ->assertJsonStructure(['links', 'meta']);
    }

    public function test_un_livre_absent_retourne_404(): void
    {
        $this->getJson('/api/livres/999')
            ->assertNotFound();
    }

    public function test_un_visiteur_ne_peut_pas_modifier_un_livre(): void
    {
        $livre = Livre::factory()->create();

        $this->putJson("/api/livres/{$livre->id}", [
            'titre' => 'Tentative',
        ])->assertUnauthorized();

        $this->assertDatabaseHas('livres', [
            'id' => $livre->id,
            'titre' => $livre->titre,
        ]);
    }

    public function test_un_administrateur_peut_modifier_un_livre(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create();

        Sanctum::actingAs($user);

        $this->putJson("/api/livres/{$livre->id}", [
            'titre' => 'Titre modifié',
        ])->assertOk()->assertJsonPath('data.titre', 'Titre modifié');

        $this->assertDatabaseHas('livres', [
            'id' => $livre->id,
            'titre' => 'Titre modifié',
        ]);
    }

    public function test_un_autre_compte_ne_peut_pas_modifier_le_livre(): void
    {
        $livre = Livre::factory()->create();
        $other = User::factory()->create();

        Sanctum::actingAs($other);

        $this->putJson("/api/livres/{$livre->id}", [
            'titre' => 'Tentative',
        ])->assertForbidden();

        $this->assertDatabaseHas('livres', [
            'id' => $livre->id,
            'titre' => $livre->titre,
        ]);
    }

    public function test_un_administrateur_peut_creer_un_livre(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $auteur = Auteur::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/livres', [
            'titre' => 'Créé par API',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
        ])->assertStatus(201)
          ->assertJsonPath('data.titre', 'Créé par API');

        $this->assertDatabaseHas('livres', ['titre' => 'Créé par API']);
    }

    public function test_un_membre_ne_peut_pas_creer_un_livre(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $auteur = Auteur::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/livres', [
            'titre' => 'Livre refusé',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
        ])->assertForbidden();

        $this->assertDatabaseCount('livres', 0);
    }

    public function test_la_creation_accepte_une_image(): void
    {
        Storage::fake(config('filesystems.uploads'));

        $user = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $auteur = Auteur::factory()->create();

        Sanctum::actingAs($user);

        $this->post('/api/livres', [
            'titre' => 'Livre illustré',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
            'image' => UploadedFile::fake()->image('photo.png'),
        ], ['Accept' => 'application/json'])->assertStatus(201);

        $livre = Livre::firstOrFail();

        $this->assertNotNull($livre->image_path);
        Storage::disk(config('filesystems.uploads'))->assertExists($livre->image_path);
    }

    public function test_un_administrateur_peut_supprimer_un_livre(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $livre = Livre::factory()->create();

        Sanctum::actingAs($user);

        $this->deleteJson("/api/livres/{$livre->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('livres', ['id' => $livre->id]);
    }

    public function test_une_creation_invalide_retourne_422(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $auteur = Auteur::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/livres', [
            'titre' => '',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
        ])->assertStatus(422)
          ->assertJsonValidationErrors('titre');

        $this->assertDatabaseCount('livres', 0);
    }

    public function test_api_creation_non_connecte_refusee(): void
    {
        $auteur = Auteur::factory()->create();

        $this->postJson('/api/livres', ['titre' => 'Livre', 'genre' => 'Roman', 'auteur_id' => $auteur->id])
            ->assertUnauthorized();

        $this->assertDatabaseCount('livres', 0);
    }

    public function test_api_suppression_non_connecte_refusee(): void
    {
        $livre = Livre::factory()->create();

        $this->deleteJson("/api/livres/{$livre->id}")
            ->assertUnauthorized();

        $this->assertDatabaseHas('livres', ['id' => $livre->id]);
    }

    public function test_api_suppression_refusee_membre(): void
    {
        $livre = Livre::factory()->create();
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MEMBER]));

        $this->deleteJson("/api/livres/{$livre->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('livres', ['id' => $livre->id]);
    }

    public function test_api_modification_livre_absent_404(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]));

        $this->putJson('/api/livres/999', ['titre' => 'Livre'])
            ->assertNotFound();
    }

    public function test_api_suppression_livre_absent_404(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]));

        $this->deleteJson('/api/livres/999')
            ->assertNotFound();
    }

    public function test_api_modification_invalide_422(): void
    {
        $livre = Livre::factory()->create();
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]));

        $this->putJson("/api/livres/{$livre->id}", ['titre' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('titre');

        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'titre' => $livre->titre]);
    }
}
