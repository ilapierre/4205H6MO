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
