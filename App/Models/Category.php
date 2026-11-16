<?php

namespace App\Models;

use Framework\Core\Model;

class Category extends Model
{
    protected static ?string $tableName = 'categories';

    public ?int $id = null;
    public string $name = '';
    public string $description = '';

    // ORM načíta produkty prepojené cez products.categoryId.
    public function getProducts(): array
    {
        return $this->getAllRelated(Product::class, 'categoryId');
    }
}
