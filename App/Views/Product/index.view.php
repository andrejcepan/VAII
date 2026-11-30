<?php

/** @var \App\Models\Product[] $products */
/** @var \App\Models\Category[] $categories */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>
<div class="page-heading">
    <h1>Produkty</h1>
    <?php if ($isAdmin): ?>
        <a class="button primary" href="<?= e($link->url('product.form')) ?>">Pridať produkt</a>
    <?php endif; ?>
</div>

<?php if (!$products): ?>
    <p class="panel">Zatiaľ nie sú pridané žiadne produkty.<?= $isAdmin ? ' Pridajte prvý produkt.' : '' ?></p>
<?php else: ?>
    <section id="product-catalog" aria-label="Zoznam produktov">
        <div id="product-tools" hidden>
            <form id="product-filters" class="panel product-filters" aria-label="Filtrovanie produktov">
                <div class="form-field">
                    <label for="product-search">Hľadať produkt</label>
                    <input id="product-search" type="search" placeholder="Názov alebo opis" autocomplete="off">
                </div>
                <div class="form-field">
                    <label for="product-category">Kategória</label>
                    <select id="product-category">
                        <option value="">Všetky kategórie</option>
                        <option value="none">Bez kategórie</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category->id) ?>"><?= e($category->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="product-sort">Zoradiť podľa</label>
                    <select id="product-sort">
                        <option value="newest">Najnovšie pridané</option>
                        <option value="name">Názvu A – Z</option>
                        <option value="price-asc">Ceny od najnižšej</option>
                        <option value="price-desc">Ceny od najvyššej</option>
                    </select>
                </div>
                <div class="form-actions filter-actions">
                    <label><input id="product-stock" type="checkbox"> Iba skladom</label>
                    <button id="product-reset" type="button">Zrušiť filtre</button>
                </div>
            </form>
            <p id="product-count" role="status" aria-live="polite" aria-atomic="true"></p>
        </div>
        <div class="product-list">
            <?php foreach ($products as $product): ?>
                <article class="panel product-card"
                    data-name="<?= e($product->name) ?>"
                    data-category="<?= e($product->categoryId ?? 'none') ?>"
                    data-price="<?= e($product->price) ?>"
                    data-stock="<?= e($product->stock) ?>">
                    <h2><?= e($product->name) ?></h2>
                    <p>Kategória: <?= e($product->getCategory()?->name ?? 'Bez kategórie') ?></p>
                    <p class="product-description"><?= e($product->description) ?></p>
                    <p><strong><?= number_format((float) $product->price, 2, ',', ' ') ?> €</strong></p>
                    <p>Na sklade: <?= e($product->stock) ?> ks</p>
                    <?php if ($isAdmin): ?>
                        <div class="form-actions">
                            <a class="button" href="<?= e($link->url('product.form', ['id' => $product->id])) ?>">Upraviť</a>
                            <a class="button danger" href="<?= e($link->url('product.delete', ['id' => $product->id])) ?>">Odstrániť</a>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <p id="product-empty" class="panel" hidden>Žiadny produkt nezodpovedá filtrom. Skúste zmeniť vyhľadávanie alebo zrušiť filtre.</p>
    </section>
    <script src="<?= e($link->asset('js/products.js')) ?>" defer></script>
<?php endif; ?>
