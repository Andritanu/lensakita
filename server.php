<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * Emulates Apache "mod_rewrite" functionality from the PHP built-in web server.
 */

// In production environment (Wasmer Edge), fallback to SQLite if no remote MySQL host is set
if (getenv('APP_ENV') === 'production') {
    $dbHost = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '');
    if (!$dbHost || $dbHost === '127.0.0.1' || $dbHost === 'localhost') {
        putenv('DB_CONNECTION=sqlite');
        putenv('DB_DATABASE=' . __DIR__ . '/database/database.sqlite');
        putenv('SESSION_DRIVER=file');
        putenv('CACHE_STORE=file');
        $_ENV['DB_CONNECTION'] = 'sqlite';
        $_ENV['DB_DATABASE'] = __DIR__ . '/database/database.sqlite';
        $_ENV['SESSION_DRIVER'] = 'file';
        $_ENV['CACHE_STORE'] = 'file';
    }
}

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? ''
);

// If the requested URI is a real file in public directory, let the built-in server serve it
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

require_once __DIR__ . '/public/index.php';
