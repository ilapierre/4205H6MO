<?php

declare(strict_types=1);

function afficherLivres(PDO $pdo): void
{
    $livres = obtenirLivres($pdo);
    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = $nomProjet . ' - Livres';

    require __DIR__ . '/../Vues/livres/index.php';
}

function afficherLivre(PDO $pdo, int $id): void
{
    $livre = obtenirLivre($pdo, $id);

    if ($livre === null) {
        afficherErreur('Livre introuvable.', 404);
        return;
    }

    $commentaires = obtenirCommentaires($pdo, $id);
    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = $livre['titre'];

    require __DIR__ . '/../Vues/livres/afficher.php';
}
