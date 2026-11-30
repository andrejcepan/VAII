<?php

/** @var \Framework\Auth\AppUser $user */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Odhlásenie</h1>
<form class="panel product-form" method="post" action="<?= e($link->url('auth.logout')) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <p>Chcete sa odhlásiť z účtu <strong><?= e($user->getName()) ?></strong>?</p>
    <div class="form-actions">
        <button class="primary" type="submit">Odhlásiť sa</button>
        <a href="<?= e($link->url('product.index')) ?>">Zrušiť</a>
    </div>
</form>
