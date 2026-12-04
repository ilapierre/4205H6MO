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
- `APP_URL=http://localhost:8080`
- `UPLOADS_DISK=public` (les images sont enregistrées localement)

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

7. Installer et compiler l'interface React
L'interface React de la page du classement est définie par le service `node` dans `compose.yaml`:
```bash
docker compose run --rm --user "$(id -u):$(id -g)" node npm install
docker compose run --rm --user "$(id -u):$(id -g)" node npm run build
```
Sous Windows (PowerShell), retirer l'option `--user "$(id -u):$(id -g)"`.

### Post-installation
1. Migrer la base de données
Cela permet de garder l'état de la BD à jour.
```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
docker compose exec app php artisan storage:link
```

> [!NOTE]
> Pour charger des données de démonstration (facultatif):
> ```bash
> docker compose exec app php artisan db:seed
> ```
>
> | Compte | Courriel | Rôle |
> |---|---|---|
> | Administrateur | `admin@test.com` | administrateur |
> | Membre | `membre@test.com` | membre |
>
> Le mot de passe pour les deux comptes est `password`.

2. Vérifier l'état de l'application
```bash
# Voir les conteneurs actifs:
docker compose ps

# Voir les logs de l'application:
docker compose logs 
```

3. Ouvrir Bookino dans un navigateur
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

#### Erreur : la page `/app/classement` est blanche ou sans style
[Compiler l'interface React](#interface-react) et supprimer `public/hot` s'il existe.

#### Autres
Les logs de l'application contiennent davantage d'informations sur les problèmes survenants:
```bash
docker compose logs -f
```

## Tests
```bash
docker compose exec app php artisan test
```
Les tests Laravel utilisent SQLite en mémoire. Ils couvrent les réussites et les refus des fonctions principales: votes, commentaires, page React, divulgations, etc...

Le CI (`.github/workflows/ci.yml`) compile l'interface React, construit l'image Docker, puis exécute les tests `Unit` et `Feature`.

## Interface React
La page du classement est servie sous `/app/classement`. L'application redirige correctement vers le SPA et il lit ses données de `GET /api/classement`.

Compiler les ressources:
```bash
docker compose run --rm --user "$(id -u):$(id -g)" node npm run build
docker compose run --rm --service-ports --user "$(id -u):$(id -g)" node npm run dev -- --host 0.0.0.0
```

## API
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

### Collection Postman
Le dossier `testpostman/` contient la collection (`bookino.postman_collection.json`) et l'environnement
(`local.postman_environment.json`). Les identifiants et les jetons y sont vides.

## Production
Adresse publique (HTTPS): <https://bookino.onrender.com>

Le déploiement continu est décrit dans `render.yaml` (Blueprint Render) et `Dockerfile.prod`: l'image compile l'interface React, installe les dépendances, puis applique les migrations `php artisan migrate --force` et lance Apache.
Render attend les contrôles GitHub Actions du commit et vérifie `/up`.
