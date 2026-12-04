---
title: Récits
nav_order: 7
---

## Récits

Ce document représente les objectifs de développement sous forme de récits utilisateurs.

- [x] 1. **COMPLET** Comme membre, je veux voter pour le prochain livre du moment.
    - Un membre ne peut soumettre qu'un seul vote par période de vote.
    - Une tentative de vote par un membre non authentifié est refusée.
    - Le nombre de votes obtenus par chaque livre est affiché dans le classement de la période de vote.

- [x] 2. **COMPLET** Comme membre, je veux commenter sur le livre du moment.
    - Un commentaire vide n'est pas enregistré et un message d'erreur est affiché.
    - Un commentaire soumis avec succès apparaît immédiatement dans la liste des commentaires du livre.
    - L'auteur d'un commentaire peut le supprimer.

- [x] 3. **COMPLET** Comme membre, je veux être en mesure d'utiliser l'application sans divulgâcher le livre.
    - Un commentaire marqué « divulgation » est masqué par défaut et n'est visible qu'après l'avoir survolé avec la souris.
    - Un commentaire qui n'est pas marqué « divulgation » est affiché normalement.

- [x] 4. **COMPLET** Comme membre, je veux me connecter à l'application afin de sauvegarder mes intéractions.
    - Une tentative de connexion avec un identifiant ou un mot de passe erroné affiche un message d'erreur et ne permet pas l'authentification.
    - Un vote ou bien un commentaire fait après la connexion reste associé au compte du membre de manière permanente.

- [x] 5. **COMPLET** Comme membre, je veux consulter l'historique des livres déjà lus par le club afin de ne pas voter pour un livre déjà sélectionné.
    - L'historique affiche chaque livre lu avec sa date de lecture.
    - Un livre présent dans l'historique ne peut plus recevoir de vote.

- [x] 6. **COMPLET** Comme membre, je veux voir la fiche détaillée d'un livre (résumé, auteur, genre) afin de faire un choix de vote éclairé.
    - La fiche affiche au minimum le synopsis, l'auteur et le genre du livre.
    - La fiche d'un livre est accessible en cliquant sur son titre depuis la liste de vote.

- [x] 7. **COMPLET** Comme administrateur, je veux supprimer les commentaires inappropriés afin de garder la discussion respectueuse.
    - Un administrateur peut supprimer n'importe quel commentaire.
    - Une tentative de suppression du commentaire d'un autre membre par un membre non-administrateur est refusée.
    - La page d'administration affiche tous les commentaires avec un bouton pour les supprimer.

- [x] 8. **COMPLET** Comme administrateur, je veux modifier les informations d'un livre afin de corriger les erreurs.
    - Le formulaire contient d'avance les valeurs actuelles du livre.
    - Une modification invalide (titre vide, genre vide) affiche un message d'erreur.
    - Une modification valide est enregistrée dans la base de données.
