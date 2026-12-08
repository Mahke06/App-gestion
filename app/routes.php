<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

Flight::route('GET /', function () { Flight::redirect('/login'); });
foreach (['/register', '/register.php'] as $path) {
    Flight::route('GET ' . $path, ['AuthController', 'showRegister']);
    Flight::route('POST ' . $path, ['AuthController', 'postRegister']);
}
foreach (['/login', '/login.php'] as $path) {
    Flight::route('GET ' . $path, ['AuthController', 'showLogin']);
    Flight::route('POST ' . $path, ['AuthController', 'postLogin']);
}
Flight::route('POST /logout', ['AuthController', 'logout']);
