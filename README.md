# Bookino - Projet 420-5H6-MO
## Description
L'aspect le plus difficile de la lecture est la décision. Bookino offre régulièrement
des livres s'agissant de propositions partagées par d'autres utilisateurs. Les sélections
sont votées et la discussion des oeuvres est au rendez-vous!

## Stack technique
- Laravel 12
- PHP 8.2
- Apache
- MySQL 8.4
- React
- Docker
- GitHub Actions (CI), Render (déploiement) et Supabase Storage au format S3 (images en production)

## Documentation
Site de documentation (GitHub Pages): <https://ilapierre.github.io/4205H6MO/>

- [Installation et dépannage](https://ilapierre.github.io/4205H6MO/installation)
- [Tests](https://ilapierre.github.io/4205H6MO/tests)
- [Interface React](https://ilapierre.github.io/4205H6MO/interface-react)
- [API et collection Postman](https://ilapierre.github.io/4205H6MO/api)
- [Production](https://ilapierre.github.io/4205H6MO/production)
- [Récits](https://ilapierre.github.io/4205H6MO/recits)

Les sources sont dans le dossier [`docs/`](docs/).

Application en production: <https://bookino.onrender.com>

## Post-mortem
Pistes d'amélioration:
- **Formulaire d'ajout d'auteurs**: les auteurs sont créés par le seeder seulement. Un formulaire réservé aux administrateurs (route, `AuteurPolicy` et `FormRequest`, comme pour les livres) permettrait d'ajouter un livre d'un nouvel auteur.
- **Collection Postman manquante**: le dossier `testpostman/` n'est pas versionné. Il faut l'ajouter au dépôt et couvrir `GET /api/classement` ainsi que les refus (401, 403, 422).
