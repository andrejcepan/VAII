<?php

namespace App\Auth;

use Framework\Core\IIdentity;

// V session potrebujeme iba identitu a rolu, nie hash hesla.
class UserIdentity implements IIdentity
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $role
    ) {
    }

    public function getName(): string
    {
        return $this->username;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
