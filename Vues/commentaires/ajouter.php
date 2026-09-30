<?php ob_start(); ?>

<?php $premierChampErreur = array_key_first($erreurs); ?>

<h1>Ajouter un commentaire</h1>
<p>Livre : <?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?></p>

<?php if ($erreurs !== []): ?>
    <div id="resume-erreurs" role="alert">
        <h2>Le formulaire contient des erreurs</h2>
        <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="index.php?action=commentaire-ajouter" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="livre_id" value="<?= (int) $livre['id'] ?>">

    <label for="contenu">Commentaire</label>
    <textarea id="contenu" name="contenu" required maxlength="1000"
              <?= isset($erreurs['contenu']) ? 'aria-invalid="true" aria-describedby="erreur-contenu"' : '' ?>
              <?= $premierChampErreur === 'contenu' ? 'autofocus' : '' ?>><?= htmlspecialchars($valeurs['contenu'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    <?php if (isset($erreurs['contenu'])): ?>
        <p id="erreur-contenu"><?= htmlspecialchars($erreurs['contenu'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Ajouter</button>
    <a href="index.php?action=livre&id=<?= (int) $livre['id'] ?>">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
