<?php
require_once __DIR__ . '/../app/config.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (file_exists(DB_PATH) && filesize(DB_PATH) > 0) {
    fwrite(STDERR, "La base existe déjà : " . DB_PATH . PHP_EOL);
    exit(1);
}

$db = new PDO('sqlite:' . DB_PATH, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec('PRAGMA foreign_keys = ON');
$db->beginTransaction();
$db->exec(file_get_contents(__DIR__ . '/schema-07-12-26.sql'));
$db->commit();
echo "Base créée : " . DB_PATH . PHP_EOL;
