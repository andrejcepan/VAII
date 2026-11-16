-- Spúšťa sa po 01-products.sql. Funguje aj pri aktualizácii existujúcej databázy.
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jeden produkt patrí najviac do jednej kategórie. Staré produkty zostanú bez kategórie.
ALTER TABLE products
    ADD COLUMN IF NOT EXISTS categoryId INT UNSIGNED NULL;

-- Pri odstránení kategórie sa odstráni iba prepojenie, nie samotný produkt.
ALTER TABLE products
    ADD FOREIGN KEY IF NOT EXISTS fk_products_category (categoryId)
    REFERENCES categories(id) ON DELETE SET NULL;
