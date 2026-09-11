<?php

declare(strict_types=1);

function afficherLivres(PDO $pdo): void
{
    $livres = obtenirLivres($pdo);
    $titrePage = 'Livres';

    require __DIR__ . '/../Vues/livres/index.php';
}
