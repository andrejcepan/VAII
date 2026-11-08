<?php

/** @var \App\Models\Product $product */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Odstrániť produkt</h1>
<form class="panel product-form" method="post" action="<?= e($link->url('product.delete')) ?>">
    <p>Naozaj chcete odstrániť produkt <strong><?= e($product->name) ?></strong>?</p>
    <input type="hidden" name="id" value="<?= e($product->id) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="form-actions">
        <button class="danger" type="submit">Áno, odstrániť</button>
        <a href="<?= e($link->url('product.index')) ?>">Zrušiť</a>
    </div>
</form>
