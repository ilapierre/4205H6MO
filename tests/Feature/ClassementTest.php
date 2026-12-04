<?php

namespace Tests\Feature;

use App\Models\Livre;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassementTest extends TestCase
{
    use RefreshDatabase;

    public function test_classement_ordre_par_votes(): void
    {
        $deuxieme = Livre::factory()->create(['titre' => 'Livre deuxieme']);
        $premier = Livre::factory()->create(['titre' => 'Livre premier']);
        Vote::factory()->count(3)->create(['livre_id' => $premier->id]);
        Vote::factory()->count(1)->create(['livre_id' => $deuxieme->id]);

        $this->getJson('/api/classement')
            ->assertOk()
            ->assertJsonPath('data.0.titre', 'Livre premier')
            ->assertJsonPath('data.0.votes', 3)
            ->assertJsonPath('data.1.titre', 'Livre deuxieme')
            ->assertJsonPath('data.1.votes', 1);
    }

    public function test_classement_affiche_livre(): void
    {
        $livre = Livre::factory()->create([
            'titre' => 'Livre',
            'genre' => 'Science-fiction',
            'resume' => 'Resume',
        ]);
        Vote::factory()->create(['livre_id' => $livre->id]);

        $this->getJson('/api/classement')
            ->assertJsonPath('data.0.titre', 'Livre')
            ->assertJsonPath('data.0.genre', 'Science-fiction')
            ->assertJsonPath('data.0.resume', 'Resume')
            ->assertJsonPath('data.0.auteur.nom', $livre->auteur->nom)
            ->assertJsonPath('data.0.url', route('livres.show', $livre));
    }

    public function test_classement_exclus_livres_sans_votes(): void
    {
        Livre::factory()->create(['titre' => 'Livre']);

        $this->getJson('/api/classement')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_classement_ignore_mois_précédents(): void
    {
        $livre = Livre::factory()->create(['titre' => 'Livre']);
        Vote::factory()->create(['livre_id' => $livre->id, 'date_vote' => now()->subMonth()]);

        $this->getJson('/api/classement')
            ->assertJsonCount(0, 'data');
    }

    public function test_classement_vide(): void
    {
        $this->getJson('/api/classement')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_classement_show_vote(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create(['titre' => 'Livre']);

        $this->actingAs($user)->post(route('livres.vote.store', $livre));

        $this->getJson('/api/classement')
            ->assertJsonPath('data.0.titre', 'Livre')
            ->assertJsonPath('data.0.votes', 1);
    }

    public function test_classement_pagine_par_dix(): void
    {
        Vote::factory()->count(11)->create();

        $this->getJson('/api/classement')
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.last_page', 2);
    }
}
