<?php

namespace Database\Seeders;

use App\Models\Auteur;
use App\Models\Commentaire;
use App\Models\Livre;
use App\Models\Membre;
use App\Models\RetraitProposition;
use App\Models\Vote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = Membre::factory()->admin()->create([
            'nom' => 'Administrateur du club',
            'courriel' => 'admin@example.test',
        ]);

        Auteur::factory()
            ->count(5)
            ->has(Livre::factory()->count(3))
            ->create();

        Livre::factory()->refuse()->create();

        Membre::factory()
            ->count(10)
            ->has(Commentaire::factory()->count(2))
            ->create();

        Vote::factory()->count(10)->create();

        RetraitProposition::factory()->create(['admin_id' => $admin->id]);
    }
}
