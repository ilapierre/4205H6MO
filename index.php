<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Modeles/Livre.php';
require_once __DIR__ . '/Modeles/Commentaire.php';
require_once __DIR__ . '/Modeles/Membre.php';
require_once __DIR__ . '/Services/Authentification.php';
require_once __DIR__ . '/Vues/Vue.php';
require_once __DIR__ . '/Controleurs/ControleurErreur.php';
require_once __DIR__ . '/Controleurs/ControleurLivre.php';
require_once __DIR__ . '/Controleurs/ControleurCommentaire.php';
require_once __DIR__ . '/Controleurs/ControleurUtilisateur.php';
require_once __DIR__ . '/Controleurs/ControleurRecits.php';
require_once __DIR__ . '/Routage/Routeur.php';

$authentification      = new Authentification();
$livres                = new Livre($pdo);
$commentaires          = new Commentaire($pdo);
$membres               = new Membre($pdo);
$vue                   = new Vue($authentification);
$controleurErreur      = new ControleurErreur($vue);
$controleurLivre       = new ControleurLivre($livres, $commentaires, $vue, $controleurErreur);
$controleurCommentaire = new ControleurCommentaire($livres, $commentaires, $vue, $controleurErreur);
$controleurUtilisateur = new ControleurUtilisateur($membres, $authentification, $vue);
$controleurRecit       = new ControleurRecit($vue);
$routeur               = new Routeur($controleurLivre, $controleurCommentaire, $controleurUtilisateur, $controleurErreur, $controleurRecit);

try {
    $routeur->router();
} catch (InvalidArgumentException $exception) {
    $statut = in_array($exception->getCode(), [400, 404], true) ? $exception->getCode() : 400;
    $controleurErreur->afficher($exception->getMessage(), $statut);
} catch (RuntimeException $exception) {
    if (in_array($exception->getCode(), [403, 405], true)) {
        $controleurErreur->afficher($exception->getMessage(), $exception->getCode());
    } else {
        error_log($exception->getMessage());
        $controleurErreur->afficher('Une erreur empêche le traitement de la demande.', 500);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $controleurErreur->afficher('Une erreur empêche le traitement de la demande.', 500);
}
