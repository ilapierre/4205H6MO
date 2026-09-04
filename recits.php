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
      <li>Comme membre, je veux voter pour le prochain livre du moment.</li>
      <li>Comme membre, je veux commenter sur le livre du moment.</li>
      <li>Comme membre, je veux être en mesure d'utiliser l'application sans divulgâcher le livre.</li>
      <li>Comme membre, je veux me connecter à l'application afin de sauvegarder mes intéractions.</li>
      <li>Comme membre, je veux proposer un livre afin qu'il soit soumis au vote des autres membres.</li>
      <li>Comme membre, je veux consulter l'historique des livres déjà lus par le club afin de ne pas voter pour un livre déjà sélectionné.</li>
      <li>Comme membre, je veux voir la fiche détaillée d'un livre (résumé, auteur, genre) afin de faire un choix de vote éclairé.</li>
      <li>Comme administrateur, je veux gérer les propositions de livres afin de retirer celles qui sont inappropriées ou en double.</li>
    </ol>
  </body>
  <footer>
    <hr>
    <p>Auteur: <?= htmlspecialchars($auteur) ?></p>
  </footer>
</html>
