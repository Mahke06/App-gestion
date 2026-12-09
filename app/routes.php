<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/ProductPresentation.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/middlewares/AuthMiddleware.php';

$member = new AuthMiddleware();
$staff = new AuthMiddleware(['Gestionnaire', 'Admin']);
$orderDetails = new AuthMiddleware(['Utilisateur', 'Gestionnaire', 'Admin'], true);
$checkout = new AuthMiddleware(['Utilisateur', 'Gestionnaire', 'Admin'], true, '/login?next=cart');

// Routes publiques : catalogue et authentification.
Flight::route('GET /', ['ProductController', 'home']);
Flight::route('GET /home', ['ProductController', 'home']);
Flight::route('GET /games', ['ProductController', 'catalogue']);
Flight::route('GET /produits', ['ProductController', 'catalogue']);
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
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('POST /logout', ['AuthController', 'logout']);
Flight::route('GET /produits', function () { Flight::redirect('/gestion/jeux', 301); });

require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/controllers/OrderController.php';
Flight::route('GET /orders', ['OrderController', 'index']);
Flight::route('GET /orders/@id/details', ['OrderController', 'details']);

// Le panier invité reste public. Ses mutations sont protégées par un jeton CSRF.
Flight::route('GET /cart', ['CartController', 'index']);
Flight::route('GET /cart/panel', ['CartController', 'panel']);
Flight::route('POST /cart/add', ['CartController', 'add']);
Flight::route('POST /cart/update', ['CartController', 'update']);
Flight::route('POST /cart/remove', ['CartController', 'remove']);

// Comptes connectés : les contrôleurs limitent aussi les données au propriétaire.
Flight::route('GET /profil', ['AuthController', 'profile'])->addMiddleware($member);
Flight::route('GET /bibliotheque', ['AuthController', 'library'])->addMiddleware($member);
Flight::route('POST /logout', ['AuthController', 'logout'])->addMiddleware($member);
Flight::route('GET /orders', ['OrderController', 'index'])->addMiddleware($member);
Flight::route('GET /orders/@id/details', ['OrderController', 'details'])->addMiddleware($orderDetails);
Flight::route('POST /cart/checkout', ['CartController', 'checkout'])->addMiddleware($checkout);

// Gestion des clients : gestionnaire et administrateur, sur chaque route GET et POST.
Flight::route('GET /customers', ['CustomerController', 'index'])->addMiddleware($staff);
Flight::route('GET /customers/new', ['CustomerController', 'form'])->addMiddleware($staff);
Flight::route('POST /customers/new', ['CustomerController', 'save'])->addMiddleware($staff);
Flight::route('GET /customers/@id/edit', ['CustomerController', 'form'])->addMiddleware($staff);
Flight::route('POST /customers/@id/edit', ['CustomerController', 'save'])->addMiddleware($staff);
Flight::route('POST /customers/@id/delete', ['CustomerController', 'delete'])->addMiddleware($staff);
