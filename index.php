<?php
declare(strict_types=1);

$nomProjet = 'Bookino';
$auteur = 'Ian Lapierre';

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/Modeles/livre-modele.php';
    require_once __DIR__ . '/Controleurs/livre-controleur.php';

    afficherLivres($pdo);
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les livres.';
    require __DIR__ . '/Vues/erreur.php';
}

$titrePage = $nomProjet . ' - Accueil';
require __DIR__ . '/Vues/accueil.php';
