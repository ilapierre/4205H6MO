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

### Récits
Voir les [récits utilisateurs](docs/recits.md) pour les objectifs de développement.
