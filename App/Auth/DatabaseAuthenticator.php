<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;

class DatabaseAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        // Nastavenia platia predtým, než framework spustí session.
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        parent::__construct($app);
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByUsername($username);
        if ($user === null || !password_verify($password, $user->passwordHash)) {
            return null;
        }

        return new UserIdentity($user->id, $user->username, $user->role);
    }
}
