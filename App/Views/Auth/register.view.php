<?php

/** @var string $username */
/** @var string[] $errors */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Registrácia zákazníka</h1>

<?php if ($errors): ?>
    <div class="form-errors" role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="panel product-form" method="post" action="<?= e($link->url('auth.register')) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="form-field">
        <label for="username">Prihlasovacie meno</label>
        <input id="username" name="username" type="text" autocomplete="username" minlength="3" maxlength="30"
            pattern="[a-zA-Z0-9_]{3,30}" value="<?= e($username) ?>" aria-describedby="username-help" required>
        <small id="username-help">3 až 30 znakov: písmená bez diakritiky, čísla alebo podčiarkovník.</small>
    </div>
    <div class="form-field">
        <label for="password">Heslo</label>
        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72"
            aria-describedby="password-help" required>
        <small id="password-help">Aspoň 8 znakov, najviac 72 bajtov. Písmená s diakritikou zaberajú viac bajtov.</small>
    </div>
    <div class="form-field">
        <label for="passwordConfirm">Zopakujte heslo</label>
        <input id="passwordConfirm" name="passwordConfirm" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
    </div>
    <div class="form-actions">
        <button class="primary" type="submit">Zaregistrovať sa</button>
        <a href="<?= e($link->url('auth.login')) ?>">Už mám účet</a>
    </div>
</form>
