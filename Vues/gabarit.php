<?php $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="css/style.css">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1>Bookino</h1>
    <nav>
        <ul>
            <li><a href="accueil">Accueil</a></li>
            <li><a href="recits">Récits</a></li>
            <li><a href="livres">Livres</a></li>
            <li>
                <?php if ($utilisateurCourant !== null): ?>
                    <span><?= htmlspecialchars($utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                    <form action="deconnexion" method="post" style="display:inline">
                        <input type="hidden" name="jeton_csrf"
                               value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit">Se déconnecter</button>
                    </form>
                <?php else: ?>
                    <a href="connexion">Se connecter</a>
                    &nbsp;|&nbsp;
                    <a href="inscription">S'inscrire</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>

    <main>
        <?= $contenu ?>
    </main>

    <footer>
        <hr>
        <p>Auteur: Ian Lapierre</p>
    </footer>
</body>
</html>
