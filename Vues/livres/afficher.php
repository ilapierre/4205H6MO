<?php ob_start(); ?>

<p><a href="index.php?action=livres">Retour aux livres</a></p>

<article>
    <h1><?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
    <?php if ($livre['image']): ?>
        <img src="<?= htmlspecialchars($livre['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Couverture">
    <?php endif; ?>
    <p><strong><?= htmlspecialchars($livre['resume'], ENT_QUOTES, 'UTF-8') ?></strong></p>
    <p>Genre : <?= htmlspecialchars($livre['genre'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Auteur : <?= htmlspecialchars($livre['auteur_nom'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Statut : <?= htmlspecialchars($livre['statut'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php if ($livre['date_lecture']): ?>
        <small>Lu le <?= htmlspecialchars($livre['date_lecture'], ENT_QUOTES, 'UTF-8') ?></small>
    <?php endif; ?>
</article>

<?php require __DIR__ . '/../commentaires/liste.php'; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
