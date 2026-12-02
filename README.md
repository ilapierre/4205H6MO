# Bookino - Projet 420-5H6-MO
## Description
L'aspect le plus difficile de la lecture est la décision. Bookino offre régulièrement
des livres s'agissant de propositions partagées par d'autres utilisateurs. Les sélections
sont votées et la discussion des oeuvres est au rendez-vous!

## Stack technique
- Laravel 12
- PHP 8.2
- Apache
- MySQL
- Docker Compose

## Installation
1. Cloner le dépôt:
```bash
git clone https://github.com/ilapierre/4205H6MO
cd 4205H6MO
```

2. Créer le fichier .env à partir de son exemple:
```bash
# Linux/MacOS:
cp .env.example .env
```
OU
```powershell
# Windows (PowerShell):
Copy-Item .env.example .env
```

3. Modifier les variables d'environnement
Vérifier que les variables suivantes correspondent à l'environnement désiré:
- `DB_CONNECTION=mysql`
- `DB_HOST=db`
- `DB_PORT=3306`
- `DB_DATABASE=bookino`
- `DB_USERNAME=user-docker`
- `DB_PASSWORD=docker_password`
- `DB_ROOT_PASSWORD=root_password`

4. Construire et démarrer les conteneurs Docker
```bash
docker compose up --build -d
```

5. Installer les dépendances PHP
Après le démarrage des conteneurs, éxecuter:
```bash
docker compose exec app composer install
```

6. Générer une clé Laravel
```bash
docker compose exec app php artisan key:generate
```
Cette clé est utilisée lors du chiffrement des cookies et des sessions Laravel.

### Post-installation
1. Migrer la base de données
Cela permet de garder l'état de la BD à jour.
```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
```

1. Vérifier l'état de l'application
```bash
# Voir les conteneurs actifs:
docker compose ps

# Voir les logs de l'application:
docker compose logs 
```

2. Ouvrir Bookino dans un navigateur
<http://127.0.0.1:8080>

### Dépannage
#### Erreur : `vendor/autoload.php` introuvable
Installer les dépendances Laravel:
```bash
docker compose exec app composer install
```

#### Erreur : clé Laravel absente
```bash
docker compose exec app php artisan key:generate
```
Si cela persiste:
```bash
docker compose exec app php artisan config:clear
```

#### Erreur : table manquante dans la BD
```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
```

#### Erreur : `tempnam(): file created in the system's temporary directory`
```bash
docker compose exec app mkdir -p storage/framework/views storage/framework/cache storage/logs bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
docker compose exec --user www-data app sh -c 'test -w storage/framework/views && echo "Écriture permise"'
```

#### Autres
Les logs de l'application contiennent davantage d'informations sur les problèmes survenants:
```bash
docker compose logs -f
```

### API
Bookino expose une API HTTP/JSON. Les lectures sont publiques; les écritures demandent un jeton Bearer obtenu avec `POST /api/login` (Sanctum). Chaque requête doit envoyer `Accept: application/json`.

| Méthode et chemin | Paramètres | Accès | Réponses |
|---|---|---|---|
| `GET /api/livres` | `page` facultatif | Public, livres non lus | 200, avec `data`, `links` et `meta` |
| `GET /api/livres/{livre}` | Identifiant dans l'URL | Public, livre non lu | 200 ou 404 |
| `POST /api/livres` | `titre`, `genre`, `auteur_id`; `resume` et `image` facultatifs | Sanctum et permission de création | 201, 401, 403, 422 ou 429 |
| `PATCH /api/livres/{livre}` | Identifiant dans l'URL; seuls les champs à modifier | Sanctum et propriétaire du livre | 200, 401, 403, 404, 422 ou 429 |
| `DELETE /api/livres/{livre}` | Identifiant dans l'URL | Sanctum et propriétaire du livre | 204, 401, 403, 404 ou 429 |
| `POST /api/login` | `email`, `password` | Public | 200 avec `token`, 422 ou 429 |
| `POST /api/logout` | Aucun | Sanctum (jeton à révoquer) | 204 ou 401 |

Exemple de réponse pour `GET /api/livres/1` (200):
```json
{
    "data": {
        "id": 1,
        "titre": "Le Petit Prince",
        "resume": "Un pilote rencontre un petit prince.",
        "genre": "Conte",
        "statut": "propose",
        "date_lecture": null,
        "image_url": null,
        "auteur": {
            "id": 1,
            "nom": "Antoine de Saint-Exupéry"
        },
        "user": {
            "id": 1,
            "name": "Camille"
        }
    }
}
```

### Récits
Voir les [récits utilisateurs](docs/recits.md) pour les objectifs de développement.
