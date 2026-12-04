<?php

namespace Tests\Feature;

use App\Models\Auteur;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LivreImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_livre_peut_recevoir_une_image(): void
    {
        Storage::fake('public');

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
        Storage::disk('public')->assertExists($livre->image_path);
    }
}
