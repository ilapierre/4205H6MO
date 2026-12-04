<?php

namespace Tests\Feature;

use App\Models\Livre;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompteTest extends TestCase
{
    use RefreshDatabase;

    public function test_compte_affiche_livres_votes(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create(['titre' => 'Livre']);
        Vote::factory()->create(['user_id' => $user->id, 'livre_id' => $livre->id]);

        $this->actingAs($user)->get(route('account.show'))
            ->assertOk()
            ->assertSee('Livre')
            ->assertSee(route('livres.show', $livre), false);
    }

    public function test_compte_exclut_votes_des_autres(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create(['titre' => 'Livre']);
        Vote::factory()->create(['livre_id' => $livre->id]);

        $this->actingAs($user)->get(route('account.show'))
            ->assertOk()
            ->assertDontSee('Livre');
    }

    public function test_compte_sans_votes(): void
    {
        $this->actingAs(User::factory()->create())->get(route('account.show'))
            ->assertSee('Aucun vote!');
    }

    public function test_compte_non_connecte_redirige(): void
    {
        $this->get(route('account.show'))
            ->assertRedirect(route('login'));
    }
}
