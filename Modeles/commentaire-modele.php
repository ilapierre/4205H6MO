<?php

declare(strict_types=1);

function obtenirCommentaires(PDO $pdo, int $livreId): array
{
    $requete = $pdo->prepare(
        'SELECT id, livre_id, contenu, date_creation
         FROM commentaires
         WHERE livre_id = :livre_id
         ORDER BY date_creation DESC, id DESC'
    );
    $requete->execute(['livre_id' => $livreId]);

    return $requete->fetchAll();
}

function obtenirCommentaire(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT id, livre_id, contenu, date_creation
         FROM commentaires
         WHERE id = :id'
    );
    $requete->execute(['id' => $id]);

    $commentaire = $requete->fetch();

    return $commentaire ?: null;
}

function ajouterCommentaire(PDO $pdo, int $livreId, string $contenu): int
{
    $requete = $pdo->prepare(
        'INSERT INTO commentaires (livre_id, contenu)
         VALUES (:livre_id, :contenu)'
    );
    $requete->execute([
        'livre_id' => $livreId,
        'contenu'  => $contenu,
    ]);

    return (int) $pdo->lastInsertId();
}

function supprimerCommentaire(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare(
        'DELETE FROM commentaires WHERE id = :id'
    );
    $requete->execute(['id' => $id]);

    return $requete->rowCount() === 1;
}
