<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'users';

    public ?int $id = null;
    public string $username = '';
    public string $passwordHash = '';
    public string $role = 'customer';

    public static function findByUsername(string $username): ?User
    {
        // Hodnota sa posiela ako parameter, nikdy sa nepripája do SQL.
        return self::getAll('username = ?', [$username], limit: 1)[0] ?? null;
    }
}
