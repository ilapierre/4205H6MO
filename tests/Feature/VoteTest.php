<?php

namespace Tests\Feature;

use App\Models\Livre;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_personne_connectee_peut_voter_pour_un_livre(): void
    {
        // Préparer
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        // Agir
        $response = $this->actingAs($user)->post(route('livres.vote.store', $livre));

        // Vérifier
        $response->assertRedirect(route('livres.show', $livre));
        $this->assertDatabaseHas('votes', [
            'user_id' => $user->id,
            'livre_id' => $livre->id,
        ]);
    }

    public function test_une_personne_non_connectee_ne_peut_pas_voter(): void
    {
        $livre = Livre::factory()->create();

        $this->post(route('livres.vote.store', $livre))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('votes', 0);
    }

    public function test_on_ne_peut_pas_voter_deux_fois_pour_le_meme_livre(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();
        Vote::factory()->create(['user_id' => $user->id, 'livre_id' => $livre->id]);

        $this->actingAs($user)
            ->post(route('livres.vote.store', $livre))
            ->assertForbidden();

        $this->assertDatabaseCount('votes', 1);
    }

    public function test_on_ne_peut_pas_voter_pour_un_livre_deja_du_mois(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create(['date_lecture' => '2026-11-15']);

        $this->actingAs($user)
            ->post(route('livres.vote.store', $livre))
            ->assertForbidden();

        $this->assertDatabaseCount('votes', 0);
    }

    public function test_on_ne_peut_voter_qu_une_fois_par_mois(): void
    {
        $user = User::factory()->create();
        $premier = Livre::factory()->create();
        $second = Livre::factory()->create();
        Vote::factory()->create(['user_id' => $user->id, 'livre_id' => $premier->id]);

        $this->actingAs($user)
            ->post(route('livres.vote.store', $second))
            ->assertForbidden();

        $this->assertDatabaseMissing('votes', [
            'user_id' => $user->id,
            'livre_id' => $second->id,
        ]);
    }

    public function test_on_peut_voter_a_nouveau_le_mois_suivant(): void
    {
        $user = User::factory()->create();
        $premier = Livre::factory()->create();
        $second = Livre::factory()->create();
        Vote::factory()->create([
            'user_id' => $user->id,
            'livre_id' => $premier->id,
            'date_vote' => now()->subMonth(),
        ]);

        $this->actingAs($user)
            ->post(route('livres.vote.store', $second))
            ->assertRedirect(route('livres.show', $second));

        $this->assertDatabaseHas('votes', [
            'user_id' => $user->id,
            'livre_id' => $second->id,
        ]);
    }

    public function test_le_vote_d_un_autre_compte_ne_bloque_pas_le_mien(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();
        Vote::factory()->create(['livre_id' => $livre->id]);

        $this->actingAs($user)
            ->post(route('livres.vote.store', $livre))
            ->assertRedirect(route('livres.show', $livre));

        $this->assertDatabaseCount('votes', 2);
    }

    public function test_le_bouton_est_actif_avant_le_vote(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user)->get(route('livres.show', $livre))
            ->assertOk()
            ->assertSee(__('interface.vote'))
            ->assertDontSee('type="submit" disabled', false);
    }

    public function test_le_bouton_est_desactive_apres_le_vote_avec_sa_raison(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();
        Vote::factory()->create(['user_id' => $user->id, 'livre_id' => $livre->id]);

        $this->actingAs($user)->get(route('livres.show', $livre))
            ->assertSee('type="submit" disabled', false)
            ->assertSee(__('interface.vote_recorded'));
    }

    public function test_le_bouton_est_desactive_pour_un_livre_de_l_historique_avec_sa_raison(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create(['date_lecture' => '2026-11-15']);

        $this->actingAs($user)->get(route('livres.show', $livre))
            ->assertSee('type="submit" disabled', false)
            ->assertSee(__('interface.book_already_voted'));
    }

    public function test_le_bouton_est_desactive_apres_un_vote_ce_mois_ci_avec_sa_raison(): void
    {
        $user = User::factory()->create();
        $premier = Livre::factory()->create();
        $second = Livre::factory()->create();
        Vote::factory()->create(['user_id' => $user->id, 'livre_id' => $premier->id]);

        $this->actingAs($user)->get(route('livres.show', $second))
            ->assertSee('type="submit" disabled', false)
            ->assertSee(__('interface.vote_already_this_month'));
    }

    public function test_un_visiteur_ne_voit_pas_le_bouton_de_vote(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('livres.show', $livre))
            ->assertOk()
            ->assertDontSee(route('livres.vote.store', $livre), false);
    }
}
