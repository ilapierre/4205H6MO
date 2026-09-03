<?php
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

    <h2>Récits</h2>
    <p>
      Sur cette page vous trouverai plusieurs objectifs de développment
      sous forme de récits utilisateurs.
    </p>

    <ol>
      <li>Comme membre, je veux voter pour prochain livre du moment.</li>
      <li>Comme membre, je veux commenter sur le livre du moment.</li>
      <li>Comme membre, je veux être en mesure d'utiliser l'application sans divulgâcher le livre.</li>
      <li>Comme membre, je veux me connecter a l'application afin de sauvegarder mes interactions.</li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
    </ol>
  </body>
  <footer>
    <hr>
    <p>Auteur: <?= htmlspecialchars($auteur) ?></p>
  </footer>
</html>
