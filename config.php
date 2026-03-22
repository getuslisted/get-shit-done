<?php
/**
 * Food to Web — Configuration
 *
 * SECURITY: chmod 640 config.php on your server.
 * Edit values below to match your hosting environment.
 */

// ── Database credentials ────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'foodtoweb');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ── Admin password (change this!) ───────────────────────────────────
define('ADMIN_PASSWORD', 'FoodToWeb2024!');

// ── Upload settings ─────────────────────────────────────────────────
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB

// ── PDO connection helper ───────────────────────────────────────────
function db_connect(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
