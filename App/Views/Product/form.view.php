<?php

/** @var \App\Models\Product $product */
/** @var \App\Models\Category[] $categories */
/** @var string[] $errors */
/** @var string $token */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1><?= $product->id === null ? 'Pridať produkt' : 'Upraviť produkt' ?></h1>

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

<!-- Jeden formulár slúži na pridanie aj úpravu produktu. -->
<form class="panel product-form" method="post" action="<?= e($link->url('product.save')) ?>">
    <input type="hidden" name="id" value="<?= e($product->id) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">

    <div class="form-field">
        <label for="name">Názov produktu</label>
        <input id="name" name="name" type="text" maxlength="100" value="<?= e($product->name) ?>" required>
    </div>

    <div class="form-field">
        <label for="description">Opis</label>
        <textarea id="description" name="description" rows="4" maxlength="2000" required><?= e($product->description) ?></textarea>
    </div>

    <div class="form-field">
        <label for="categoryId">Kategória</label>
        <select id="categoryId" name="categoryId">
            <option value="">Bez kategórie</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category->id) ?>" <?= $product->categoryId === $category->id ? 'selected' : '' ?>>
                    <?= e($category->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label for="price">Cena (€)</label>
        <input id="price" name="price" type="number" min="0" max="999999.99" step="0.01" value="<?= e($product->price) ?>" required>
    </div>

    <div class="form-field">
        <label for="stock">Počet kusov na sklade</label>
        <input id="stock" name="stock" type="number" min="0" max="999999" step="1" value="<?= e($product->stock) ?>" required>
    </div>

    <div class="form-actions">
        <button class="primary" type="submit">Uložiť produkt</button>
        <a href="<?= e($link->url('product.index')) ?>">Zrušiť</a>
    </div>
</form>
