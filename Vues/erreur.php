<?php ob_start(); ?>

<h2>Erreur</h2>
<p><?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?></p>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/gabarit.php';
