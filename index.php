<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Modeles/livre-modele.php';
require_once __DIR__ . '/Modeles/commentaire-modele.php';
require_once __DIR__ . '/Controleurs/livre-controleur.php';
require_once __DIR__ . '/Controleurs/commentaire-controleur.php';
require_once __DIR__ . '/Controleurs/accueil-controleur.php';
require_once __DIR__ . '/Controleurs/recits-controleur.php';
require_once __DIR__ . '/Controleurs/erreur-controleur.php';

demarrerSession();
$action = $_GET['action'] ?? 'accueil';

try {
    require_once __DIR__ . '/config/database.php';

    switch ($action) {
        case 'livre':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            afficherLivre($pdo, $id);
            break;

        case 'commentaire-formulaire':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            afficherFormulaireCommentaire($pdo, $id);
            break;

        case 'commentaire-ajouter':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            ajouterCommentaireAction($pdo);
            break;

        case 'confirmer-suppression':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            confirmerSuppressionCommentaire($pdo, $id);
            break;

        case 'supprimer-commentaire':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            supprimerCommentaireAction($pdo, $id);
            break;

        case 'livres':
            afficherLivres($pdo);
            break;

        case 'recits':
            afficherRecits();
            break;

        case 'accueil':
            afficherAccueil();
            break;

        default:
            afficherErreur('Page introuvable.', 404);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    afficherErreur('Une erreur empêche le traitement de la demande.', 500);
}
