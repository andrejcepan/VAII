<?php

/** @var \App\Models\Category $category */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Odstrániť kategóriu</h1>
<form class="panel product-form" method="post" action="<?= e($link->url('category.delete')) ?>">
    <p>Naozaj chcete odstrániť kategóriu <strong><?= e($category->name) ?></strong>?</p>
    <p>Jej produkty zostanú uložené a budú označené ako „Bez kategórie“.</p>
    <input type="hidden" name="id" value="<?= e($category->id) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="form-actions">
        <button class="danger" type="submit">Áno, odstrániť</button>
        <a href="<?= e($link->url('category.index')) ?>">Zrušiť</a>
    </div>
</form>
