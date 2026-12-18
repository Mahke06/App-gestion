<?php
require_once __DIR__ . '/Reponse.php';
require_once __DIR__ . '/DeprecationMiddleware.php';
require_once __DIR__ . '/v1/CommandePresenterV1.php';
require_once __DIR__ . '/v1/CommandeControllerV1.php';
require_once __DIR__ . '/v2/CommandePresenterV2.php';
require_once __DIR__ . '/v2/CommandeControllerV2.php';

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    Flight::route('POST /commandes',     [CommandeControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'supprimer']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes',      [CommandeControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV2::class, 'lire']);
    Flight::route('POST /commandes',     [CommandeControllerV2::class, 'creer']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV2::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV2::class, 'supprimer']);
});


Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        if (str_starts_with(Flight::request()->url, '/api/v2')) {
            Reponse::ok(['erreur' => [
                'code' => 'NOT_FOUND',
                'message' => 'Route introuvable',
                'champs' => (object) [],
            ]], 404);
        } else {
            Reponse::erreur('Route introuvable', 404);
        }
    } else {
        // page 404 HTML existante
        Helper::error(404, 'Page introuvable', 'Cette page est inexistante.');
    }
});
