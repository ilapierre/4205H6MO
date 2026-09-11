<?php ob_start(); ?>

<h2>Accueil</h2>

<h3>Le grand club de lecture</h3>
<p>
    L'aspect le plus difficile de la lecture est la décision. Bookino offre régulièrement
    des livres s'agissant de propositions partagées par d'autres utilisateurs. Les sélections
    sont votées et la discussion des oeuvres est au rendez-vous!
</p>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/gabarit.php';
