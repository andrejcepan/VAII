<?php

/** @var \App\Models\Product[] $products */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-heading">
    <h1>Produkty</h1>
    <a class="button primary" href="<?= e($link->url('product.form')) ?>">Pridať produkt</a>
</div>

<?php if (!$products): ?>
    <p class="panel">Zatiaľ nie sú pridané žiadne produkty. Pridajte prvý produkt.</p>
<?php else: ?>
    <div class="product-list">
        <?php foreach ($products as $product): ?>
            <article class="panel product-card">
                <h2><?= e($product->name) ?></h2>
                <p>Kategória: <?= e($product->getCategory()?->name ?? 'Bez kategórie') ?></p>
                <p class="product-description"><?= e($product->description) ?></p>
                <p><strong><?= number_format((float) $product->price, 2, ',', ' ') ?> €</strong></p>
                <p>Na sklade: <?= e($product->stock) ?> ks</p>
                <div class="form-actions">
                    <a class="button" href="<?= e($link->url('product.form', ['id' => $product->id])) ?>">Upraviť</a>
                    <a class="button danger" href="<?= e($link->url('product.delete', ['id' => $product->id])) ?>">Odstrániť</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
