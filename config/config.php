<?php

/**
 * Application bootstrap / configuration.
 *
 * Loads Composer's autoloader, reads environment variables from a .env
 * file (when present) and exposes a small set of configuration
 * constants used across the app. Every page includes this file first.
 */

declare(strict_types=1);

$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
}

// Load .env if both the library and the file are available. The app
// still works without a .env by falling back to the defaults below.
if (class_exists(\Dotenv\Dotenv::class) && is_file(__DIR__ . '/../.env')) {
    \Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();
}

/**
 * Tiny helper to read an env var with a default.
 */
function env(string $key, ?string $default = null): ?string
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }
    return $value;
}

define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'lgu_db'));
define('DB_USER', env('DB_USER', 'lgu_user'));
define('DB_PASS', env('DB_PASS', 'lgu_pass'));
define('APP_NAME', env('APP_NAME', 'LGU Management System'));
