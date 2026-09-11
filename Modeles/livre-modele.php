<?php

declare(strict_types=1);

function obtenirArticles(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT id, titre, resume, contenu, date_publie
         FROM articles
         ORDER BY date_publie DESC, id DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}
