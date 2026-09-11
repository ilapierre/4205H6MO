<?php

declare(strict_types=1);

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/Modeles/livre-modele.php';
    require_once __DIR__ . '/Controleurs/livre-controleur.php';

    afficherLivres($pdo);
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = $nomProjet . ' - Erreur';
    $messageErreur = 'Impossible de charger les livres.';
    require __DIR__ . '/Vues/erreur.php';
}
