<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/controllers/ProductController.php';

require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/services/ProductPresentation.php';

Flight::route('GET /', ['ProductController', 'home']);
Flight::route('GET /home', ['ProductController', 'home']);
Flight::route('GET /games', ['ProductController', 'catalogue']);
Flight::route('GET /categories', ['ProductController', 'categories']);
Flight::route('GET /categories/@id', ['ProductController', 'category']);
Flight::route('GET /platformes', ['ProductController', 'platforms']);
Flight::route('GET /platformes/@id', ['ProductController', 'platform']);
Flight::route('GET /product/@id', ['ProductController', 'show']);
require_once __DIR__ . '/controllers/ManagementController.php';
Flight::route('GET /gestion/jeux', ['ManagementController', 'games']);
Flight::route('GET /gestion/jeux/nouveau', ['ManagementController', 'newGame']);
Flight::route('POST /gestion/jeux', ['ManagementController', 'createGame']);
Flight::route('GET /gestion/jeux/@id/modifier', ['ManagementController', 'editGame']);
Flight::route('POST /gestion/jeux/@id/modifier', ['ManagementController', 'updateGame']);
Flight::route('GET /gestion/categories', ['ManagementController', 'categories']);
Flight::route('POST /gestion/categories', ['ManagementController', 'createCategory']);
Flight::route('GET /gestion/categories/@id/modifier', ['ManagementController', 'editCategory']);
Flight::route('POST /gestion/categories/@id/modifier', ['ManagementController', 'updateCategory']);
Flight::route('GET /gestion/platformes', ['ManagementController', 'platforms']);
Flight::route('GET /gestion/platformes/@id/modifier', ['ManagementController', 'editPlatform']);
Flight::route('POST /gestion/platformes/@id/modifier', ['ManagementController', 'updatePlatform']);
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('GET /profil', ['AuthController', 'profile']);
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('POST /logout', ['AuthController', 'logout']);
Flight::route('GET /produits', function () { Flight::redirect('/gestion/jeux', 301); });

require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/controllers/OrderController.php';
Flight::route('GET /orders', ['OrderController', 'index']);
Flight::route('GET /orders/@id/details', ['OrderController', 'details']);

require_once __DIR__ . '/controllers/CartController.php';
Flight::route('GET /cart', ['CartController', 'index']);
Flight::route('GET /cart/panel', ['CartController', 'panel']);
Flight::route('POST /cart/add', ['CartController', 'add']);
Flight::route('POST /cart/update', ['CartController', 'update']);
Flight::route('POST /cart/remove', ['CartController', 'remove']);
Flight::route('POST /cart/checkout', ['CartController', 'checkout']);

require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/controllers/CustomerController.php';
Flight::route('GET /customers', ['CustomerController', 'index']);
Flight::route('GET /customers/new', ['CustomerController', 'form']);
Flight::route('POST /customers/new', ['CustomerController', 'save']);
Flight::route('GET /customers/@id/edit', ['CustomerController', 'form']);
Flight::route('POST /customers/@id/edit', ['CustomerController', 'save']);
Flight::route('POST /customers/@id/delete', ['CustomerController', 'delete']);
