<?php

declare(strict_types=1);

function afficherFormulaireCommentaire(
    PDO $pdo,
    int $livreId,
    array $erreurs = [],
    array $valeurs = []
): void {
    $livre = obtenirLivre($pdo, $livreId);

    if ($livre === null) {
        afficherErreur('Livre introuvable.', 404);
        return;
    }

    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = 'Ajouter un commentaire';
    require __DIR__ . '/../Vues/commentaires/ajouter.php';
}

function ajouterCommentaireAction(PDO $pdo): void
{
    $livreId = filter_input(INPUT_POST, 'livre_id', FILTER_VALIDATE_INT);
    $contenu = trim((string) ($_POST['contenu'] ?? ''));
    $erreurs = [];

    if ($livreId === false || $livreId === null) {
        afficherErreur('Identifiant invalide.', 400);
        return;
    }

    if (obtenirLivre($pdo, $livreId) === null) {
        afficherErreur('Livre introuvable.', 404);
        return;
    }

    if (mb_strlen($contenu) < 3 || mb_strlen($contenu) > 1000) {
        $erreurs['contenu'] = 'Le commentaire doit contenir de 3 à 1000 caractères.';
    }

    if ($erreurs !== []) {
        afficherFormulaireCommentaire($pdo, $livreId, $erreurs, [
            'contenu' => $contenu,
        ]);
        return;
    }

    ajouterCommentaire($pdo, $livreId, $contenu);
    header('Location: index.php?action=livre&id=' . $livreId);
    exit;
}

function confirmerSuppressionCommentaire(PDO $pdo, int $id): void
{
    $commentaire = obtenirCommentaire($pdo, $id);

    if ($commentaire === null) {
        afficherErreur('Commentaire introuvable.', 404);
        return;
    }

    $nomProjet = 'Bookino';
    $auteur = 'Ian Lapierre';
    $titrePage = 'Confirmer la suppression';
    require __DIR__ . '/../Vues/commentaires/confirmer-suppression.php';
}

function supprimerCommentaireAction(PDO $pdo, int $id): void
{
    $commentaire = obtenirCommentaire($pdo, $id);

    if ($commentaire === null) {
        afficherErreur('Commentaire introuvable.', 404);
        return;
    }

    supprimerCommentaire($pdo, $id);

    header('Location: index.php?action=livre&id=' . $commentaire['livre_id']);
    exit;
}
