<?php

namespace App\Models;

use Framework\Core\Model;

// Jeden objekt predstavuje jeden riadok tabuľky products.
// Metódy getAll(), getOne(), save() a delete() poskytuje ORM frameworku.
class Product extends Model
{
    protected static ?string $tableName = 'products';

    public ?int $id = null;
    public string $name = '';
    public string $description = '';
    // Cena a počet zostávajú textom aj pri neplatnom vstupe vo formulári.
    public string $price = '';
    public string $stock = '0';
}
