<h1>Créer un compte</h1>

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

<form action="inscrire" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="nom">Nom</label>
    <input id="nom" name="nom" type="text" required
           value="<?= htmlspecialchars($valeurs['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           <?= isset($erreurs['nom']) ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>>
    <?php if (isset($erreurs['nom'])): ?>
        <p id="erreur-nom"><?= htmlspecialchars($erreurs['nom'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="courriel">Courriel</label>
    <input id="courriel" name="courriel" type="email" required
           value="<?= htmlspecialchars($valeurs['courriel'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="email"
           <?= isset($erreurs['courriel']) ? 'aria-invalid="true" aria-describedby="erreur-courriel"' : '' ?>>
    <?php if (isset($erreurs['courriel'])): ?>
        <p id="erreur-courriel"><?= htmlspecialchars($erreurs['courriel'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="mot_de_passe">Mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password" required
           autocomplete="new-password" minlength="8"
           <?= isset($erreurs['mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-mot-de-passe"' : '' ?>>
    <?php if (isset($erreurs['mot_de_passe'])): ?>
        <p id="erreur-mot-de-passe"><?= htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="mot_de_passe_confirm">Confirmer le mot de passe</label>
    <input id="mot_de_passe_confirm" name="mot_de_passe_confirm" type="password" required
           autocomplete="new-password"
           <?= isset($erreurs['mot_de_passe_confirm']) ? 'aria-invalid="true" aria-describedby="erreur-confirmation"' : '' ?>>
    <?php if (isset($erreurs['mot_de_passe_confirm'])): ?>
        <p id="erreur-confirmation"><?= htmlspecialchars($erreurs['mot_de_passe_confirm'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Créer le compte</button>
</form>

<p><a href="connexion">Déjà un compte ? Se connecter</a></p>
