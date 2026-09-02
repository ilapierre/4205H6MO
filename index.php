<?php
$versionPhp = phpversion();
$nomProjet = 'Bookino';
$auteur = 'Ian Lapierre';
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($nomProjet) ?></title>
  </head>
  <body>
    <h1><?= htmlspecialchars($nomProjet) ?></h1>
    
    <ul>
      <li>Sélections</li>
      <li>À propos</li>
      <li>Se connecter</li>
    </ul>

    <h2>Le grand club de lecture</h2>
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
