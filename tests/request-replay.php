<?php
require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/app/services/RequestReplay.php';

function assertReplay(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}

$_SESSION = [];
$calls = 0;
$_POST['request_key'] = str_repeat('a', 64);
$action = RequestReplay::wrap('/demo', static function () use (&$calls): void {
    $calls++;
    Flight::response()->status(303)->header('Location', '/demo/result');
});

Flight::response()->clear();
$action();
assertReplay($calls === 1, 'premier envoi exécuté une fois');
Flight::response()->clear();
$action();
assertReplay($calls === 1, 'reprise avec la même clé ne répète pas l’action');
assertReplay(
    Flight::response()->status() === 303 && Flight::response()->getHeader('Location') === '/demo/result',
    'réponse de redirection initiale rejouée'
);

$_POST['request_key'] = str_repeat('c', 64);
$jsonCalls = 0;
$jsonAction = RequestReplay::wrap('/demo/json', static function () use (&$jsonCalls): void {
    $jsonCalls++;
    Flight::response()->status(200)
        ->header('Content-Type', 'application/json; charset=utf-8')
        ->write('{"success":true,"count":1}');
});
Flight::response()->clear();
$jsonAction();
Flight::response()->clear();
$jsonAction();
assertReplay($jsonCalls === 1, 'requête AJAX rejouée sans répéter la mutation');
assertReplay(Flight::response()->getBody() === '{"success":true,"count":1}', 'réponse JSON initiale rejouée');

$_POST['request_key'] = str_repeat('b', 64);
$temporaryFailures = 0;
$retryable = RequestReplay::wrap('/demo/failure', static function () use (&$temporaryFailures): void {
    $temporaryFailures++;
    Flight::response()->status(503)->write('Réessayable');
});
Flight::response()->clear();
$retryable();
Flight::response()->clear();
$retryable();
assertReplay($temporaryFailures === 2, 'erreur temporaire non mémorisée et nouvelle tentative autorisée');

$_POST['request_key'] = str_repeat('d', 64);
$uncertainCalls = 0;
$uncertain = RequestReplay::wrap('/demo/uncertain', static function () use (&$uncertainCalls): void {
    $uncertainCalls++;
    throw new RuntimeException('Résultat inconnu');
});
Flight::response()->clear();
try {
    $uncertain();
} catch (RuntimeException $e) {
    assertReplay($e->getMessage() === 'Résultat inconnu', 'erreur inattendue propagée');
}
Flight::response()->clear();
$uncertain();
assertReplay($uncertainCalls === 1, 'issue incertaine bloquée contre une seconde mutation');
assertReplay(Flight::response()->status() === 409, 'l’utilisateur est invité à vérifier le résultat');
