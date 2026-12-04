<?php

namespace Tests\Feature;

use App\Models\Auteur;
use App\Models\Livre;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LivreImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_livre_peut_recevoir_une_image(): void
    {
        Storage::fake(config('filesystems.uploads'));

        $user = User::factory()->create(['email_verified_at' => now(), 'role' => User::ROLE_MANAGER]);
        $auteur = Auteur::factory()->create();

        $this->actingAs($user)->post(route('livres.store'), [
            'titre' => 'Livre illustré',
            'genre' => 'Roman',
            'auteur_id' => $auteur->id,
            'resume' => 'Un résumé valide.',
            'image' => UploadedFile::fake()->image('photo.png'),
        ])->assertRedirect();

        $livre = Livre::firstOrFail();

        $this->assertDatabaseHas('livres', ['id' => $livre->id]);
        Storage::disk(config('filesystems.uploads'))->assertExists($livre->image_path);
    }

    public function test_livres_liste_affiche_couverture(): void
    {
        Livre::factory()->create(['image_path' => 'livres/couverture.png']);

        $this->get(route('livres.index'))
            ->assertOk()
            ->assertSee(Storage::disk(config('filesystems.uploads'))->url('livres/couverture.png'), false);
    }

    public function test_classement_affiche_couverture(): void
    {
        $livre = Livre::factory()->create(['image_path' => 'livres/couverture.png']);
        Vote::factory()->create(['livre_id' => $livre->id]);

        $this->getJson('/api/classement')
            ->assertOk()
            ->assertJsonPath('data.0.image_url', Storage::disk(config('filesystems.uploads'))->url('livres/couverture.png'));
    }

    public function test_livres_sans_image_sans_couverture(): void
    {
        Livre::factory()->create(['image_path' => null]);

        $this->get(route('livres.index'))
            ->assertOk()
            ->assertDontSee('<img', false);
    }
}
