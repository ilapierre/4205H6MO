<?php ob_start(); ?>

<h1><?= htmlspecialchars($nomProjet, ENT_QUOTES, 'UTF-8') ?></h1>
<ul>
    <li><a href="index.php">Accueil</a></li>
    <li><a href="recits.php">Recits</a></li>
    <li><a href="livres.php">Livres</a></li>
    <li>À propos</li>
    <li>Se connecter</li>
</ul>

<h2>Accueil</h2>

<h3>Le grand club de lecture</h3>
<p>
    L'aspect le plus difficile de la lecture est la décision. Bookino offre régulièrement
    des livres s'agissant de propositions partagées par d'autres utilisateurs. Les sélections
    sont votées et la discussion des oeuvres est au rendez-vous!
</p>

<footer>
    <hr>
    <p>Auteur: <?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?></p>
</footer>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/gabarit.php';
