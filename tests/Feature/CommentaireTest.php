<?php

namespace Tests\Feature;

use App\Models\Commentaire;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentaireTest extends TestCase
{
    use RefreshDatabase;

    public function test_commentaire_ajoute(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user)->post(route('commentaires.store', $livre), ['contenu' => 'Bravo'])
            ->assertRedirect(route('livres.show', $livre));

        $this->assertDatabaseHas('commentaires', [
            'user_id' => $user->id,
            'livre_id' => $livre->id,
            'contenu' => 'Bravo',
            'est_divulgation' => false,
        ]);
    }

    public function test_commentaire_divulgation_enregistre(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user)->post(route('commentaires.store', $livre), [
            'contenu' => 'Spoiler',
            'est_divulgation' => '1',
        ])->assertRedirect(route('livres.show', $livre));

        $this->assertDatabaseHas('commentaires', ['contenu' => 'Spoiler', 'est_divulgation' => true]);
    }

    public function test_commentaire_vide_refuse(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user)->post(route('commentaires.store', $livre), ['contenu' => ''])
            ->assertSessionHasErrors('contenu');

        $this->assertDatabaseCount('commentaires', 0);
    }

    public function test_commentaire_trop_court_refuse(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user)->post(route('commentaires.store', $livre), ['contenu' => 'ab'])
            ->assertSessionHasErrors('contenu');

        $this->assertDatabaseCount('commentaires', 0);
    }

    public function test_commentaire_trop_long_refuse(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user)->post(route('commentaires.store', $livre), ['contenu' => str_repeat('a', 1001)])
            ->assertSessionHasErrors('contenu');

        $this->assertDatabaseCount('commentaires', 0);
    }

    public function test_commentaire_non_connecte_refuse(): void
    {
        $livre = Livre::factory()->create();

        $this->post(route('commentaires.store', $livre), ['contenu' => 'Bravo'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('commentaires', 0);
    }

    public function test_commentaire_formulaire_reserve_aux_connectes(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('commentaires.create', $livre))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get(route('commentaires.create', $livre))
            ->assertOk()
            ->assertSee($livre->titre);
    }

    public function test_fiche_affiche_commentaires(): void
    {
        $livre = Livre::factory()->create();
        Commentaire::factory()->create(['livre_id' => $livre->id, 'contenu' => 'Bravo']);

        $this->get(route('livres.show', $livre))
            ->assertOk()
            ->assertSee('Bravo');
    }

    public function test_fiche_sans_commentaire(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('livres.show', $livre))
            ->assertSee(__('interface.no_comments'));
    }

    public function test_fiche_marque_divulgation(): void
    {
        $livre = Livre::factory()->create();
        Commentaire::factory()->create(['livre_id' => $livre->id, 'contenu' => 'Spoiler', 'est_divulgation' => true]);
        Commentaire::factory()->create(['livre_id' => $livre->id, 'contenu' => 'Normal', 'est_divulgation' => false]);

        $this->get(route('livres.show', $livre))
            ->assertSee('<blockquote class="divulgation">Spoiler</blockquote>', false)
            ->assertDontSee('class="divulgation">Normal', false);
    }

    public function test_commentaire_supprime_par_auteur(): void
    {
        $user = User::factory()->create();
        $commentaire = Commentaire::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->from(route('livres.show', $commentaire->livre_id))
            ->delete(route('commentaires.destroy', $commentaire))
            ->assertRedirect(route('livres.show', $commentaire->livre_id));

        $this->assertDatabaseMissing('commentaires', ['id' => $commentaire->id]);
    }

    public function test_commentaire_suppression_refusee_autre_membre(): void
    {
        $commentaire = Commentaire::factory()->create();

        $this->actingAs(User::factory()->create())->delete(route('commentaires.destroy', $commentaire))
            ->assertForbidden();

        $this->assertDatabaseHas('commentaires', ['id' => $commentaire->id]);
    }

    public function test_commentaire_supprime_par_admin(): void
    {
        $commentaire = Commentaire::factory()->create();
        $admin = User::factory()->create(['role' => User::ROLE_MANAGER]);

        $this->actingAs($admin)->from(route('livres.show', $commentaire->livre_id))
            ->delete(route('commentaires.destroy', $commentaire))
            ->assertRedirect(route('livres.show', $commentaire->livre_id));

        $this->assertDatabaseMissing('commentaires', ['id' => $commentaire->id]);
    }

    public function test_commentaire_suppression_non_connecte_refusee(): void
    {
        $commentaire = Commentaire::factory()->create();

        $this->delete(route('commentaires.destroy', $commentaire))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('commentaires', ['id' => $commentaire->id]);
    }

    public function test_commentaire_bouton_supprimer_selon_role(): void
    {
        $commentaire = Commentaire::factory()->create();
        $url = route('commentaires.destroy', $commentaire);

        $this->actingAs($commentaire->user)->get(route('livres.show', $commentaire->livre_id))
            ->assertSee($url, false);

        $this->actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]))
            ->get(route('livres.show', $commentaire->livre_id))
            ->assertSee($url, false);

        $this->actingAs(User::factory()->create())->get(route('livres.show', $commentaire->livre_id))
            ->assertDontSee($url, false);
    }
}
