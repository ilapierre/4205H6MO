---
title: Installation
---

# Installation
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

## Post-installation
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

## Dépannage
### Erreur : `vendor/autoload.php` introuvable
Installer les dépendances Laravel:
```bash
docker compose exec app composer install
```

### Erreur : clé Laravel absente
```bash
docker compose exec app php artisan key:generate
```
Si cela persiste:
```bash
docker compose exec app php artisan config:clear
```

### Erreur : table manquante dans la BD
```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
```

### Erreur : `tempnam(): file created in the system's temporary directory`
```bash
docker compose exec app mkdir -p storage/framework/views storage/framework/cache storage/logs bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
docker compose exec --user www-data app sh -c 'test -w storage/framework/views && echo "Écriture permise"'
```

### Erreur : la page `/app/classement` est blanche ou sans style
[Compiler l'interface React](interface-react) et supprimer `public/hot` s'il existe.

### Autres
Les logs de l'application contiennent davantage d'informations sur les problèmes survenants:
```bash
docker compose logs -f
```
