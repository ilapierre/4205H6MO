<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpaTest extends TestCase
{
    use RefreshDatabase;

    public function test_spa_classement_affichee(): void
    {
        $this->withoutVite()->get(route('spa', ['path' => 'classement']))
            ->assertOk()
            ->assertSee('id="app"', false)
            ->assertSee('data-title="'.__('interface.classement').'"', false);
    }

    public function test_spa_garde_la_barre_du_site(): void
    {
        $this->withoutVite()->get(route('spa', ['path' => 'classement']))
            ->assertSee('class="barre"', false)
            ->assertSee(route('livres.index'), false);
    }

    public function test_spa_url_inconnue_affichee(): void
    {
        $this->withoutVite()->get('/app/page-inconnue')
            ->assertOk()
            ->assertSee('id="app"', false);
    }

    public function test_spa_ancienne_adresse_redirige(): void
    {
        $this->get('/classement')
            ->assertRedirect('/app/classement');
    }

    public function test_spa_lien_dans_la_barre(): void
    {
        $this->get(route('livres.index'))
            ->assertSee(route('spa', ['path' => 'classement']), false);
    }
}
