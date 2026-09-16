<?php ob_start(); ?>

<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($livres === []): ?>
    <p>Aucun livre n'est disponible.</p>
<?php else: ?>
    <?php foreach ($livres as $livre): ?>
        <article>
            <?php if ($livre['image']): ?>
                <img src="<?= htmlspecialchars($livre['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Couverture">
            <?php endif; ?>
            <div>
                <h2>
                    <a href="index.php?action=livre&id=<?= (int) $livre['id'] ?>">
                        <?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </h2>
                <p><strong><?= htmlspecialchars($livre['resume'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p>Genre : <?= htmlspecialchars($livre['genre'], ENT_QUOTES, 'UTF-8') ?></p>
                <p>Statut : <?= htmlspecialchars($livre['statut'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php if ($livre['date_lecture']): ?>
                    <small>Lu le <?= htmlspecialchars($livre['date_lecture'], ENT_QUOTES, 'UTF-8') ?></small>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
