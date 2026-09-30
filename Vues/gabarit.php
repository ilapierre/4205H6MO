<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1><?= htmlspecialchars($nomProjet, ENT_QUOTES, 'UTF-8') ?></h1>
    <nav>
        <ul>
            <li><a href="index.php?action=accueil">Accueil</a></li>
            <li><a href="index.php?action=recits">Récits</a></li>
            <li><a href="index.php?action=livres">Livres</a></li>
            <li>À propos</li>
            <li>Se connecter</li>
        </ul>
    </nav>

    <main>
        <?= $contenu ?>
    </main>

    <footer>
        <hr>
        <p>Auteur: <?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?></p>
    </footer>
</body>
</html>
