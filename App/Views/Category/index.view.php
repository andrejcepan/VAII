<?php

/** @var \App\Models\Category[] $categories */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-heading">
    <h1>Kategórie</h1>
    <a class="button primary" href="<?= e($link->url('category.form')) ?>">Pridať kategóriu</a>
</div>

<?php if (!$categories): ?>
    <p class="panel">Zatiaľ nie sú vytvorené žiadne kategórie. Pridajte prvú kategóriu.</p>
<?php else: ?>
    <div class="product-list">
        <?php foreach ($categories as $category): ?>
            <article class="panel product-card">
                <h2><?= e($category->name) ?></h2>
                <p class="product-description"><?= e($category->description) ?></p>
                <h3>Priradené produkty</h3>
                <?php $products = $category->getProducts(); ?>
                <?php if (!$products): ?>
                    <p>Žiadne priradené produkty.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($products as $product): ?>
                            <li><a href="<?= e($link->url('product.form', ['id' => $product->id])) ?>"><?= e($product->name) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="form-actions">
                    <a class="button" href="<?= e($link->url('category.form', ['id' => $category->id])) ?>">Upraviť</a>
                    <a class="button danger" href="<?= e($link->url('category.delete', ['id' => $category->id])) ?>">Odstrániť</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
