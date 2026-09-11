<?php

declare(strict_types=1);

function afficherArticles(PDO $pdo): void
{
    $articles = obtenirArticles($pdo);
    $titrePage = 'Blogue du chapitre 2';

    require __DIR__ . '/../Vues/articles/index.php';
}
