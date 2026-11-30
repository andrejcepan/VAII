<?php

/** @var string $username */
/** @var string $error */
/** @var bool $registered */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Prihlásenie</h1>

<?php if ($registered): ?>
    <p class="panel" role="status">Účet bol vytvorený. Teraz sa môžete prihlásiť.</p>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <p class="form-errors" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<form class="panel product-form" method="post" action="<?= e($link->url('auth.login')) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="form-field">
        <label for="username">Prihlasovacie meno</label>
        <input id="username" name="username" type="text" autocomplete="username" maxlength="30" value="<?= e($username) ?>" required>
    </div>
    <div class="form-field">
        <label for="password">Heslo</label>
        <input id="password" name="password" type="password" autocomplete="current-password" maxlength="72" required>
    </div>
    <div class="form-actions">
        <button class="primary" type="submit">Prihlásiť sa</button>
        <a href="<?= e($link->url('auth.register')) ?>">Vytvoriť zákaznícky účet</a>
    </div>
</form>
