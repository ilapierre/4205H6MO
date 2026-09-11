<?php

declare(strict_types=1);

function afficherRecits(): void
{
    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = $nomProjet . ' - Récits';

    require __DIR__ . '/../Vues/recits.php';
}
