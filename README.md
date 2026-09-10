# Projet 4205H6MO - Bookino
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
3. Changer la variable `<Directory>` dans la configuration Apache pour représenter le répertoire de votre projet.
```conf
<Directory "C:/Projets/projet">
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```
4. Établir un `Alias` dans la configuration Apache afin de faciliter l'accès au projet.
```conf
Alias /projet "C:/Projets/projet"
```
5. Accéder à l'application web via [](http://localhost/projet/)
6. Optionnel - Accéder à la base de données à partir de MySQL Workbench avec l'addresse `127.0.0.1:3306`.

*Veuillez noter que Apache doit être redémarré après chaque modification.*
