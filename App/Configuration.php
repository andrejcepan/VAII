<?php

namespace App;

use Framework\Core\ErrorHandler;
use Framework\DB\DefaultConventions;

class Configuration
{
    // Základné nastavenia aplikácie.
    public const APP_NAME = 'Futbalový e-shop';
    public const FW_VERSION = '3.0.7';

    // Spoločný layout: App/Views/Layouts/root.layout.view.php.
    public const ROOT_LAYOUT = 'root';

    // Používateľom nezobrazujeme interné chyby ani údaje z databázových dotazov.
    public const SHOW_EXCEPTION_DETAILS = false;
    public const ERROR_HANDLER_CLASS = ErrorHandler::class;

    // PHP server a CLI používajú lokálnu DB; Apache v Dockeri používa službu db.
    public const DB_HOST = PHP_SAPI === 'apache2handler' ? 'db' : '127.0.0.1';
    public const DB_NAME = 'vaiicko_db';
    public const DB_USER = 'vaiicko_user';
    public const DB_PASS = 'dtb456';
    public const DB_CONVENTIONS_CLASS = DefaultConventions::class;
    public const SHOW_SQL_QUERY = false;

    // Framework uloží overenú identitu do session a chránené stránky presmeruje na login.
    public const AUTH_CLASS = \App\Auth\DatabaseAuthenticator::class;
    public const LOGIN_URL = '?c=auth&a=login';
    public const IDENTITY_SESSION_KEY = 'fw.session.user.identity';

    // Predvolené nastavenia frameworku pre budúce nahrávanie súborov a modely.
    public const UPLOAD_DIR = 'uploads' . DIRECTORY_SEPARATOR;
    public const UPLOAD_URL = '/uploads/';
    public const MODEL_REQUIRE_FILLABLE = true;

    // Dodatočné pravidlá načítavania zdrojov (CSP) zatiaľ nie sú zapnuté.
    public const CONTENT_SECURITY_POLICY = null;
    public const CONTENT_SECURITY_POLICY_REPORT_ONLY = true;
}
