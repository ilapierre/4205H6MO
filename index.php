<?php
declare(strict_types=1);

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/Modeles/livre-modele.php';
    require_once __DIR__ . '/Controleurs/livre-controleur.php';

    afficherArticles($pdo);
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les articles.';
    require __DIR__ . '/Vues/erreur.php';
}

$versionPhp = phpversion();
$nomProjet = 'Bookino';
$auteur = 'Ian Lapierre';
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($nomProjet) ?> - Accueil</title>
  </head>
  <body>
    <h1><?= htmlspecialchars($nomProjet) ?></h1>
    <ul>
      <li><a href="index.php">Accueil</a></li>
      <li>Sélections</li>
      <li>À propos</li>
      <li><a href="recits.php">Recits</a></li>
      <li>Se connecter</li>
    </ul>

    <h2>Accueil</h2>


    <h3>Le grand club de lecture</h3>
    <p>
      L'aspect le plus difficile de la lecture est la décision. Bookino offre régulièrement
      des livres s'agissant de propositions partagées par d'autres utilisateurs. Les sélections
      sont votées et la discussion des oeuvres est au rendez-vous!
    </p>
  </body>
  <footer>
    <hr>
    <p>Auteur: <?= htmlspecialchars($auteur) ?></p>
  </footer>
</html>
