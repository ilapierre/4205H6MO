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
      <li>
        Comme membre, je veux voter pour le prochain livre du moment.
        <ul>
          <li>Un membre ne peut soumettre qu'un seul vote par période de vote.</li>
          <li>Une tentative de vote par un membre non authentifié est refusée.</li>
          <li>Le nombre de votes obtenus par chaque livre est affiché après la période de vote.</li>
        </ul>
      </li>
      <li>
        Comme membre, je veux commenter sur le livre du moment.
        <ul>
          <li>Un commentaire vide n'est pas enregistré et un message d'erreur est affiché.</li>
          <li>Un commentaire soumis avec succès apparaît immédiatement dans la liste des commentaires du livre.</li>
          <li>Seul l'auteur d'un commentaire ou un administrateur peut le supprimer.</li>
        </ul>
      </li>
      <li>
        Comme membre, je veux être en mesure d'utiliser l'application sans divulgâcher le livre.
        <ul>
          <li>Un commentaire marqué « divulgation » est masqué par défaut et n'est visible qu'après un clic.</li>
          <li>Une option « masquer les divulgations » peut être activée qui s'applique à toutes les pages de commentaires.</li>
        </ul>
      </li>
      <li>
        Comme membre, je veux me connecter à l'application afin de sauvegarder mes intéractions.
        <ul>
          <li>Une tentative de connexion avec un identifiant ou un mot de passe erroné affiche un message d'erreur et ne permet pas l'authentification.</li>
          <li>Après une connexion réussie, un message de "Bonjour" est affiché sur la page d'accueil.</li>
          <li>Un vote ou bien un commentaire fait après la connexion reste associé au compte du membre de manière permanente.</li>
        </ul>
      </li>
      <li>
        Comme membre, je veux proposer un livre afin qu'il soit soumis au vote des autres membres.
        <ul>
          <li>Une proposition est refusée si elle ne contient pas de titre ou d'auteur et un message d'erreur est affiché.</li>
          <li>Une proposition soumise avec succès apparaît dans la liste des livres en attente de vote.</li>
          <li>Une proposition pour un livre déjà lu est refusée.</li>
        </ul>
      </li>
      <li>
        Comme membre, je veux consulter l'historique des livres déjà lus par le club afin de ne pas voter pour un livre déjà sélectionné.
        <ul>
          <li>L'historique affiche chaque livre lu avec sa date de lecture, avec des options de filtre.</li>
          <li>Un livre présent dans l'historique ne peut pas être soumis de nouveau comme proposition.</li>
        </ul>
      </li>
      <li>
        Comme membre, je veux voir la fiche détaillée d'un livre (résumé, auteur, genre) afin de faire un choix de vote éclairé.
        <ul>
          <li>La fiche affiche au minimum le synopsis, l'auteur et le genre du livre.</li>
          <li>La fiche d'un livre est accessible en cliquant sur son titre depuis la liste de vote.</li>
        </ul>
      </li>
      <li>
        Comme administrateur, je veux gérer les propositions de livres afin de retirer celles qui sont inappropriées ou en double.
        <ul>
          <li>Un administrateur qui retire une proposition la fait disparaître de la liste soumise au vote.</li>
          <li>Une tentative de retrait d'une proposition par un membre non-administrateur est refusée.</li>
          <li>Chaque retrait de proposition est enregistré dans un historique indiquant qui l'a retirée et à quel moment.</li>
        </ul>
      </li>
    </ol>
  </body>
  <footer>
    <hr>
    <p>Auteur: <?= htmlspecialchars($auteur) ?></p>
  </footer>
</html>
