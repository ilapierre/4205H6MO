<section>
    <h2>Commentaires</h2>

    <p>
        <a href="index.php?action=commentaire-formulaire&id=<?= (int) $livre['id'] ?>">
            Ajouter un commentaire
        </a>
    </p>

    <?php if ($commentaires === []): ?>
        <p>Aucun commentaire.</p>
    <?php else: ?>
        <?php foreach ($commentaires as $commentaire): ?>
            <article>
                <p><?= nl2br(htmlspecialchars($commentaire['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>
                <small>
                    Anonyme,
                    <?= htmlspecialchars($commentaire['date_creation'], ENT_QUOTES, 'UTF-8') ?>
                </small>
                <p>
                    <a href="index.php?action=confirmer-suppression&id=<?= (int) $commentaire['id'] ?>">
                        Supprimer ce commentaire
                    </a>
                </p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
