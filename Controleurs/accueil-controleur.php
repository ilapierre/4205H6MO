<?php

declare(strict_types=1);

function afficherAccueil(): void
{
    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = $nomProjet . ' - Accueil';

    require __DIR__ . '/../Vues/accueil.php';
}
