<?php

declare(strict_types=1);

function obtenirLivres(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT id, titre, resume, genre, auteur_id, statut, date_lecture, image
         FROM livres
         ORDER BY date_lecture DESC, id DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}

function obtenirLivre(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT l.id, l.titre, l.resume, l.genre, l.statut, l.date_lecture, l.image,
                a.nom AS auteur_nom
         FROM livres l
         JOIN auteurs a ON l.auteur_id = a.id
         WHERE l.id = :id'
    );
    $requete->execute(['id' => $id]);

    $livre = $requete->fetch();

    return $livre ?: null;
}
