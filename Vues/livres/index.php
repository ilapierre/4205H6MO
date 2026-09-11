<?php ob_start(); ?>

<h2>Livres</h2>

<?php if ($livres === []): ?>
    <p>Aucun livre n'est disponible.</p>
<?php else: ?>
    <?php foreach ($livres as $livre): ?>
        <article>
            <img src="<?= htmlspecialchars($livre['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Couverture">
            <div>
                <h2><?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p><strong><?= htmlspecialchars($livre['resume'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p>Genre : <?= htmlspecialchars($livre['genre'], ENT_QUOTES, 'UTF-8') ?></p>
                <p>Statut : <?= htmlspecialchars($livre['statut'], ENT_QUOTES, 'UTF-8') ?></p>
                <small>
                    Lu le
                    <?= htmlspecialchars($livre['date_lecture'], ENT_QUOTES, 'UTF-8') ?>
                </small>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
