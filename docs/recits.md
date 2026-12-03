## Récits

Ce document représente les objectifs de développement sous forme de récits utilisateurs.

- [x] 1. **COMPLET** Comme membre, je veux voter pour le prochain livre du moment.
    - Un membre ne peut soumettre qu'un seul vote par période de vote.
    - Une tentative de vote par un membre non authentifié est refusée.
    - **TODO** Le nombre de votes obtenus par chaque livre est affiché après la période de vote.

- [x] 2. **COMPLET** Comme membre, je veux commenter sur le livre du moment.
    - Un commentaire vide n'est pas enregistré et un message d'erreur est affiché.
    - Un commentaire soumis avec succès apparaît immédiatement dans la liste des commentaires du livre.
    - Seul l'auteur d'un commentaire ou un administrateur peut le supprimer.

- [ ] 3. Comme membre, je veux être en mesure d'utiliser l'application sans divulgâcher le livre.
    - Un commentaire marqué « divulgation » est masqué par défaut et n'est visible qu'après un clic.
    - Une option « masquer les divulgations » peut être activée qui s'applique à toutes les pages de commentaires.

- [x]  4. **COMPLET** Comme membre, je veux me connecter à l'application afin de sauvegarder mes intéractions.
    - Une tentative de connexion avec un identifiant ou un mot de passe erroné affiche un message d'erreur et ne permet pas l'authentification.
    - Un vote ou bien un commentaire fait après la connexion reste associé au compte du membre de manière permanente.

- [ ] 5. Comme membre, je veux proposer un livre afin qu'il soit soumis au vote des autres membres.
    - Une proposition est refusée si elle ne contient pas de titre ou d'auteur et un message d'erreur est affiché.
    - Une proposition soumise avec succès apparaît dans la liste des livres en attente de vote.
    - Une proposition pour un livre déjà lu est refusée.

- [ ] 6. **COMPLET** Comme membre, je veux consulter l'historique des livres déjà lus par le club afin de ne pas voter pour un livre déjà sélectionné.
    - L'historique affiche chaque livre lu avec sa date de lecture.
    - Un livre présent dans l'historique ne peut pas être soumis de nouveau comme proposition.

- [x] 7. **COMPLET** Comme membre, je veux voir la fiche détaillée d'un livre (résumé, auteur, genre) afin de faire un choix de vote éclairé.
    - La fiche affiche au minimum le synopsis, l'auteur et le genre du livre.
    - La fiche d'un livre est accessible en cliquant sur son titre depuis la liste de vote.

- [ ] 8. Comme administrateur, je veux gérer les propositions de livres afin de retirer celles qui sont inappropriées ou en double.
    - Un administrateur qui retire une proposition la fait disparaître de la liste soumise au vote.
    - Une tentative de retrait d'une proposition par un membre non-administrateur est refusée.
    - Chaque retrait de proposition est enregistré dans un historique indiquant qui l'a retirée et à quel moment.

- [ ] 9. Comme administrateur, je veux modifier les informations d'un livre afin de corriger les erreurs.
    - Le formulaire contient d'avance les valeurs actuelles du livre.
    - Une modification invalide (titre vide, résumé vide) affiche un message d'erreur.
    - Une modification valide est enregistrée dans la base de données.
