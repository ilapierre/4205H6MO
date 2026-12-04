<?php

namespace Tests\Feature;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoriqueTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_historique_affiche_les_livres_avec_leur_mois_de_lecture(): void
    {
        // Préparer
        Livre::factory()->create(['titre' => 'Livre de novembre', 'date_lecture' => '2026-11-15']);
        Livre::factory()->create(['titre' => 'Livre de decembre', 'date_lecture' => '2026-12-01']);

        // Agir
        $response = $this->withSession(['locale' => 'en'])->get(route('historique.index'));

        // Vérifier
        $response->assertOk()
            ->assertSeeInOrder(['December 2026', 'Livre de decembre', 'November 2026', 'Livre de novembre']);
    }

    public function test_l_historique_exclut_les_livres_sans_date_de_lecture(): void
    {
        Livre::factory()->create(['titre' => 'Livre en vote', 'date_lecture' => null]);

        $this->get(route('historique.index'))
            ->assertOk()
            ->assertDontSee('Livre en vote');
    }

    public function test_l_historique_vide_affiche_un_message(): void
    {
        $this->get(route('historique.index'))
            ->assertOk()
            ->assertSee(__('interface.no_history'));
    }

    public function test_le_titre_mene_a_la_fiche_du_livre(): void
    {
        $livre = Livre::factory()->create(['date_lecture' => '2026-11-15']);

        $this->get(route('historique.index'))
            ->assertSee(route('livres.show', $livre), false);
    }
}
