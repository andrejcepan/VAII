// Produkty už načítalo PHP. JavaScript mení iba ich zobrazenie na stránke.
class ProductCatalog {
    constructor(root) {
        this.root = root;
        this.form = root.querySelector('#product-filters');
        this.search = root.querySelector('#product-search');
        this.category = root.querySelector('#product-category');
        this.sort = root.querySelector('#product-sort');
        this.stock = root.querySelector('#product-stock');
        this.list = root.querySelector('.product-list');
        this.count = root.querySelector('#product-count');
        this.empty = root.querySelector('#product-empty');
        this.products = this.readProducts();
        this.bindEvents();
        this.update();
        root.querySelector('#product-tools').hidden = false;
    }

    // Údaje z kariet načítame raz, nie pri každom stlačení klávesu.
    readProducts() {
        return Array.from(this.list.querySelectorAll('.product-card')).map((card, index) => ({
            element: card,
            name: card.dataset.name,
            searchText: this.normalize(card.dataset.name + ' ' + card.querySelector('.product-description').textContent),
            category: card.dataset.category,
            price: Number(card.dataset.price),
            stock: Number(card.dataset.stock),
            originalOrder: index
        }));
    }

    bindEvents() {
        this.search.addEventListener('input', () => this.update());
        for (const control of [this.category, this.sort, this.stock]) {
            control.addEventListener('change', () => this.update());
        }
        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.update();
        });
        this.root.querySelector('#product-reset').addEventListener('click', () => this.reset());
    }

    // Napríklad „tréningová“ nájdeme aj cez „treningova“.
    normalize(text) {
        return text.toLocaleLowerCase('sk').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    matches(product, words) {
        const matchesText = words.every((word) => product.searchText.includes(word));
        const matchesCategory = this.category.value === '' || product.category === this.category.value;
        const matchesStock = !this.stock.checked || product.stock > 0;
        return matchesText && matchesCategory && matchesStock;
    }

    compare(first, second) {
        switch (this.sort.value) {
            case 'name':
                return first.name.localeCompare(second.name, 'sk') || first.originalOrder - second.originalOrder;
            case 'price-asc':
                return first.price - second.price || first.originalOrder - second.originalOrder;
            case 'price-desc':
                return second.price - first.price || first.originalOrder - second.originalOrder;
            default:
                return first.originalOrder - second.originalOrder;
        }
    }

    update() {
        const text = this.normalize(this.search.value.trim());
        const words = text === '' ? [] : text.split(/\s+/);
        const sortedProducts = [...this.products].sort((first, second) => this.compare(first, second));
        const fragment = document.createDocumentFragment();
        let visibleCount = 0;

        for (const product of sortedProducts) {
            const visible = this.matches(product, words);
            product.element.hidden = !visible;
            if (visible) {
                visibleCount++;
            }
            // Presúvame pôvodné karty, preto odkazy na úpravu a mazanie zostanú funkčné.
            fragment.append(product.element);
        }

        this.list.append(fragment);
        this.count.textContent = `Zobrazené produkty: ${visibleCount} z ${this.products.length}`;
        this.empty.hidden = visibleCount > 0;
    }

    reset() {
        this.form.reset();
        this.update();
        this.search.focus();
    }
}

const productCatalog = document.querySelector('#product-catalog');
if (productCatalog) {
    new ProductCatalog(productCatalog);
}
