<?php
$valeurTitre  = $valeurs !== [] ? $valeurs['titre']  : $livre['titre'];
$valeurResume = $valeurs !== [] ? $valeurs['resume']  : $livre['resume'];
$valeurGenre  = $valeurs !== [] ? $valeurs['genre']   : $livre['genre'];
$valeurStatut = $valeurs !== [] ? $valeurs['statut']  : $livre['statut'];
$premierChampErreur = array_key_first($erreurs);
?>

<h1>Modifier un livre</h1>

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

<form action="livre-mettre-a-jour" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $livre['id'] ?>">

    <label for="titre">Titre</label>
    <input id="titre" name="titre" type="text" required maxlength="200"
           value="<?= htmlspecialchars($valeurTitre, ENT_QUOTES, 'UTF-8') ?>"
           <?= isset($erreurs['titre']) ? 'aria-invalid="true" aria-describedby="erreur-titre"' : '' ?>
           <?= $premierChampErreur === 'titre' ? 'autofocus' : '' ?>>
    <?php if (isset($erreurs['titre'])): ?>
        <p id="erreur-titre"><?= htmlspecialchars($erreurs['titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="resume">Résumé</label>
    <textarea id="resume" name="resume"
              <?= isset($erreurs['resume']) ? 'aria-invalid="true" aria-describedby="erreur-resume"' : '' ?>
              <?= $premierChampErreur === 'resume' ? 'autofocus' : '' ?>><?= htmlspecialchars($valeurResume, ENT_QUOTES, 'UTF-8') ?></textarea>
    <?php if (isset($erreurs['resume'])): ?>
        <p id="erreur-resume"><?= htmlspecialchars($erreurs['resume'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="genre">Genre</label>
    <input id="genre" name="genre" type="text" maxlength="50"
           value="<?= htmlspecialchars($valeurGenre ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="statut">Statut</label>
    <select id="statut" name="statut"
            <?= isset($erreurs['statut']) ? 'aria-invalid="true"' : '' ?>>
        <option value="propose"       <?= $valeurStatut === 'propose'       ? 'selected' : '' ?>>Proposé</option>
        <option value="vote_en_cours" <?= $valeurStatut === 'vote_en_cours' ? 'selected' : '' ?>>Vote en cours</option>
        <option value="lu"            <?= $valeurStatut === 'lu'            ? 'selected' : '' ?>>Lu</option>
    </select>
    <?php if (isset($erreurs['statut'])): ?>
        <p><?= htmlspecialchars($erreurs['statut'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Enregistrer</button>
    <a href="livre/<?= (int) $livre['id'] ?>">Annuler</a>
</form>
