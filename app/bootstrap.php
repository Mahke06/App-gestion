<?php
require_once __DIR__ . '/config.php';

session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

Flight::register('db', 'PDO', ['sqlite:' . DB_PATH, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]]);
Flight::after('db', function ($params, $pdo) {
    $pdo->exec('PRAGMA foreign_keys = ON');
});

Flight::before('start', static function () {
    try {
        (new OrderRepository(Flight::db()))->actualiserStatutsAutomatiques();
    } catch (Throwable $e) {
        error_log('Actualisation automatique des commandes : ' . $e->getMessage());
    }
});

Flight::set('flight.views.path', __DIR__ . '/views');
require_once __DIR__ . '/routes.php';
