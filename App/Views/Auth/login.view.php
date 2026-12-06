<?php

/** @var string|null $message */
/** @var string $login */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="form-page auth-page">
    <h1>Prihlásenie</h1>

    <?php if ($message !== null) { ?>
        <div class="alert"><?= e($message) ?></div>
    <?php } ?>

    <form method="post" action="<?= $link->url('auth.login') ?>" class="card record-form">
        <label for="login" class="form-label">Prihlasovacie meno</label>
        <input type="text" id="login" name="login" required autofocus autocomplete="username"
               value="<?= e($login) ?>">

        <label for="password" class="form-label">Heslo</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">Prihlásiť sa</button>
        </div>
    </form>

    <p class="muted">Nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa</a>.</p>
</div>
