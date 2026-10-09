<h1>Confirmer la suppression</h1>

<p>Voulez-vous supprimer ce commentaire ?</p>

<blockquote>
    <?= nl2br(htmlspecialchars($commentaire['contenu'], ENT_QUOTES, 'UTF-8')) ?>
</blockquote>

<form action="supprimer-commentaire" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $commentaire['id'] ?>">
    <button type="submit">Confirmer la suppression</button>
    <a href="livre/<?= (int) $commentaire['livre_id'] ?>">Annuler</a>
</form>
