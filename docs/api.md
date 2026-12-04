---
title: API
---

# API
Bookino expose une API HTTP/JSON. Les lectures sont publiques; les écritures demandent un jeton Bearer obtenu avec `POST /api/login` (Sanctum). Chaque requête doit envoyer `Accept: application/json`.

| Méthode et chemin | Paramètres | Accès | Réponses |
|---|---|---|---|
| `GET /api/livres` | `page` facultatif | Public, livres non lus | 200, avec `data`, `links` et `meta` |
| `GET /api/livres/{livre}` | Identifiant dans l'URL | Public, livre non lu | 200 ou 404 |
| `POST /api/livres` | `titre`, `genre`, `auteur_id`; `resume` et `image` facultatifs | Sanctum et administrateur | 201, 401, 403, 422 ou 429 |
| `PUT /api/livres/{livre}` | Identifiant dans l'URL; seuls les champs à modifier | Sanctum et administrateur | 200, 401, 403, 404, 422 ou 429 |
| `DELETE /api/livres/{livre}` | Identifiant dans l'URL | Sanctum et administrateur | 204, 401, 403, 404 ou 429 |
| `POST /api/login` | `email`, `password` | Public | 200 avec `token`, 422 ou 429 |
| `POST /api/logout` | Aucun | Sanctum (jeton à révoquer) | 204 ou 401 |
| `GET /api/classement` | `page` facultatif | Public, votes du mois courant | 200, avec `data` (rang trié par votes, `votes`, `auteur`, `url`), `links` et `meta` |

Exemple de réponse pour `GET /api/livres/1` (200):
```json
{
    "data": {
        "id": 1,
        "titre": "Le Petit Prince",
        "resume": "Un pilote rencontre un petit prince.",
        "genre": "Conte",
        "date_lecture": null,
        "image_url": null,
        "auteur": {
            "id": 1,
            "nom": "Antoine de Saint-Exupéry"
        }
    }
}
```

## Collection Postman
Le dossier `testpostman/` contient la collection (`bookino.postman_collection.json`) et l'environnement
(`local.postman_environment.json`). Les identifiants et les jetons y sont vides.
