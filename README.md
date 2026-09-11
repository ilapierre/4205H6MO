# Bookino - Projet 420-5H6-MO
## Description
L'aspect le plus difficile de la lecture est la décision. Bookino offre régulièrement
des livres s'agissant de propositions partagées par d'autres utilisateurs. Les sélections
sont votées et la discussion des oeuvres est au rendez-vous!
___
## Stack technique
- AMPPS
- Apache
- PHP v8.2
- MySQL & MySQL Workbench
- IDE

#### Extensions PHP requises
Décommenter (retirer le `;`) dans le `php.ini` d'AMPPS, en adaptant les chemins/versions au besoin :
- `zend_extension=php_xdebug.dll` — debug
- `pdo_odbc` — PDO via ODBC
- `pdo_mysql` — PDO vers MySQL
- `intl` — i18n (dates, langues, etc.)
- `mysqli` — accès MySQL (alternative à PDO)
- `openssl` — TLS/HTTPS, crypto
___
## Comment l'utiliser
1. Cloner le repo de ce projet.
2. Lancer AMPPS et s'assurer que Php, Apache et MySQL sont activés.
3. Reconstruire la base de données à partir de MySQL Workbench, connecté à `127.0.0.1:3306` :
   - Exécuter `database/schema.sql` (crée la BD `bookino` et ses tables).
   - **OPTIONNEL** - Exécuter `database/ajout-10-lignes.sql` permet de générer un échantillon de données. (ex: Démo)
4. Changer la variable `<Directory>` dans la configuration Apache pour représenter le répertoire de votre projet.
```conf
<Directory "C:/Projets/projet">
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```
5. Établir un `Alias` dans la configuration Apache afin de faciliter l'accès au projet.
```conf
Alias /projet "C:/Projets/projet"
```
6. Ajouter les variables d'environnement dans la configuration Apache (`httpd.conf`), utilisées par `config/database.php` :
```conf
SetEnv DB_HOST "[votre valeur]"
SetEnv DB_PORT "[votre valeur]"
SetEnv DB_DATABASE "[votre valeur]"
SetEnv DB_USERNAME "[votre valeur]"
SetEnv DB_PASSWORD "[votre valeur]"
```
7. Accéder à l'application web via http://localhost:PORT/projet/
8. Accéder à la base de données à partir de MySQL Workbench avec l'addresse `127.0.0.1:3306`.

> [!IMPORTANT]
> Veuillez noter que Apache doit être redémarré après chaque modification.
