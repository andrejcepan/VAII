<?php

/** @var \App\Models\Category $category */
/** @var \App\Models\Product[] $products */
/** @var int[] $selectedIds */
/** @var string[] $errors */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1><?= $category->id === null ? 'Pridať kategóriu' : 'Upraviť kategóriu' ?></h1>

<?php if ($errors): ?>
    <div class="form-errors" role="alert">
        <p><strong>Skontrolujte zadané údaje:</strong></p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="panel product-form" method="post" action="<?= e($link->url('category.save')) ?>">
    <input type="hidden" name="id" value="<?= e($category->id) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">

    <div class="form-field">
        <label for="name">Názov kategórie</label>
        <input id="name" name="name" type="text" maxlength="100" value="<?= e($category->name) ?>" required>
    </div>
    <div class="form-field">
        <label for="description">Opis</label>
        <textarea id="description" name="description" rows="4" maxlength="2000" required><?= e($category->description) ?></textarea>
    </div>

    <fieldset class="product-selection">
        <legend>Produkty v kategórii</legend>
        <p>Zaškrtnuté produkty sa priradia sem, aj keď teraz patria do inej kategórie.
            Odškrtnutím produktu z tejto kategórie zrušíte jeho priradenie.</p>
        <?php if (!$products): ?>
            <p>Zatiaľ nemáte žiadne produkty. Kategóriu môžete uložiť aj bez nich.</p>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
            <label class="product-option">
                <input type="checkbox" name="productIds[]" value="<?= e($product->id) ?>"
                    <?= in_array($product->id, $selectedIds, true) ? 'checked' : '' ?>>
                <span><?= e($product->name) ?> (<?= e($product->getCategory()?->name ?? 'Bez kategórie') ?>)</span>
            </label>
        <?php endforeach; ?>
    </fieldset>

    <div class="form-actions">
        <button class="primary" type="submit">Uložiť kategóriu</button>
        <a href="<?= e($link->url('category.index')) ?>">Zrušiť</a>
    </div>
</form>
