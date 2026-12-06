<?php

/** @var string[] $errors */
/** @var string $login */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="form-page auth-page">
    <h1>Registrácia</h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert">
            <?php foreach ($errors as $error) { ?>
                <div><?= e($error) ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <form method="post" action="<?= $link->url('auth.register') ?>" class="card record-form">
        <label for="login" class="form-label">Prihlasovacie meno</label>
        <input type="text" id="login" name="login" required minlength="3" maxlength="50"
               pattern="[a-zA-Z0-9_]+" autocomplete="username" value="<?= e($login) ?>">

        <label for="password" class="form-label">Heslo (aspoň 8 znakov)</label>
        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">

        <label for="password2" class="form-label">Heslo znova</label>
        <input type="password" id="password2" name="password2" required minlength="8" autocomplete="new-password">

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">Zaregistrovať sa</button>
        </div>
    </form>

    <p class="muted">Už máte účet? <a href="<?= $link->url('auth.login') ?>">Prihláste sa</a>.</p>
</div>
