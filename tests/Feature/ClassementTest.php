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

        $response = $this->get(route('classement.index'));

        $response->assertOk()->assertSeeInOrder([
            '1.', 'Livre premier', __('interface.votes', ['count' => 3]),
            '2.', 'Livre deuxieme', __('interface.votes', ['count' => 1]),
        ]);
    }

    public function test_classement_affiche_livre(): void
    {
        $livre = Livre::factory()->create([
            'titre' => 'Livre',
            'genre' => 'Science-fiction',
            'resume' => 'Resume',
        ]);
        Vote::factory()->create(['livre_id' => $livre->id]);

        $this->get(route('classement.index'))
            ->assertSee('Livre')
            ->assertSee($livre->auteur->nom)
            ->assertSee('Science-fiction')
            ->assertSee('Resume')
            ->assertSee(route('livres.show', $livre), false);
    }

    public function test_classement_exclus_livres_sans_votes(): void
    {
        Livre::factory()->create(['titre' => 'Livre']);

        $this->get(route('classement.index'))
            ->assertOk()
            ->assertDontSee('Livre');
    }

    public function test_classement_ignore_mois_précédents(): void
    {
        $livre = Livre::factory()->create(['titre' => 'Livre']);
        Vote::factory()->create(['livre_id' => $livre->id, 'date_vote' => now()->subMonth()]);

        $this->get(route('classement.index'))
            ->assertDontSee('Livre')
            ->assertSee(__('interface.no_classement'));
    }

    public function test_classement_vide(): void
    {
        $this->get(route('classement.index'))
            ->assertOk()
            ->assertSee(__('interface.no_classement'));
    }

    public function test_classement_show_vote(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create(['titre' => 'Livre']);

        $this->actingAs($user)->post(route('livres.vote.store', $livre));

        $this->get(route('classement.index'))
            ->assertSeeInOrder(['1.', 'Livre', __('interface.votes', ['count' => 1])]);
    }
}