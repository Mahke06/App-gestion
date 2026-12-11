<?php
require_once __DIR__ . '/entities/AuditLog.php';
require_once __DIR__ . '/repositories/AuditLogRepository.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/RegistrationConfirmation.php';
require_once __DIR__ . '/services/PasswordResetService.php';
require_once __DIR__ . '/services/ProductPresentation.php';
require_once __DIR__ . '/services/OutilsCrud.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/PasswordResetRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/repositories/StockRepository.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/repositories/DashboardRepository.php';
require_once __DIR__ . '/middlewares/AuthMiddleware.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/AdminUserController.php';

$member = new AuthMiddleware();
$staff = new AuthMiddleware(['Gestionnaire', 'Admin']);
$admin = new AuthMiddleware(['Admin']);
$orderDetails = new AuthMiddleware(['Utilisateur', 'Gestionnaire', 'Admin'], true);
$buyer = new AuthMiddleware(['Utilisateur']);
$checkout = new AuthMiddleware(['Utilisateur'], true);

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
Flight::route('GET /dashboard', ['DashboardController', 'index'])->addMiddleware($staff);
require_once __DIR__ . '/controllers/ManagementController.php';
Flight::route('GET /gestion', ['ManagementController', 'index'])->addMiddleware($staff);
Flight::route('GET /gestion/comptes', ['AdminUserController', 'index'])->addMiddleware($admin);
Flight::route('GET /gestion/comptes/nouveau', ['AdminUserController', 'form'])->addMiddleware($admin);
Flight::route('POST /gestion/comptes', ['AdminUserController', 'save'])->addMiddleware($admin);
Flight::route('GET /gestion/comptes/@id/modifier', ['AdminUserController', 'form'])->addMiddleware($admin);
Flight::route('POST /gestion/comptes/@id/modifier', ['AdminUserController', 'save'])->addMiddleware($admin);
Flight::route('POST /gestion/comptes/@id/supprimer', ['AdminUserController', 'delete'])->addMiddleware($admin);
Flight::route('GET /gestion/jeux', ['ManagementController', 'games']);
Flight::route('GET /gestion/jeux/nouveau', ['ManagementController', 'newGame']);
Flight::route('POST /gestion/jeux', ['ManagementController', 'createGame']);
Flight::route('GET /gestion/jeux/@id/modifier', ['ManagementController', 'editGame']);
Flight::route('POST /gestion/jeux/@id/modifier', ['ManagementController', 'updateGame']);
Flight::route('POST /gestion/jeux/@id/supprimer', ['ManagementController', 'deleteGame'])->addMiddleware($staff);
Flight::route('GET /gestion/categories', ['ManagementController', 'categories']);
Flight::route('POST /gestion/categories', ['ManagementController', 'createCategory']);
Flight::route('GET /gestion/categories/@id/modifier', ['ManagementController', 'editCategory']);
Flight::route('POST /gestion/categories/@id/modifier', ['ManagementController', 'updateCategory']);
Flight::route('POST /gestion/categories/@id/supprimer', ['ManagementController', 'deleteCategory'])->addMiddleware($staff);
Flight::route('GET /gestion/platformes', ['ManagementController', 'platforms']);
Flight::route('POST /gestion/platformes', ['ManagementController', 'createPlatform'])->addMiddleware($staff);
Flight::route('GET /gestion/platformes/@id/modifier', ['ManagementController', 'editPlatform']);
Flight::route('POST /gestion/platformes/@id/modifier', ['ManagementController', 'updatePlatform']);
Flight::route('POST /gestion/platformes/@id/supprimer', ['ManagementController', 'deletePlatform'])->addMiddleware($staff);
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('GET /register/confirmation', ['AuthController', 'showRegistrationConfirmation']);
Flight::route('POST /register/confirmation', ['AuthController', 'confirmRegistration']);
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('GET /forgot-password', ['AuthController', 'showForgot']);
Flight::route('POST /forgot-password', ['AuthController', 'postForgot']);
Flight::route('GET /reset-password', ['AuthController', 'showReset']);
Flight::route('POST /reset-password', ['AuthController', 'postReset']);

// Le panier et ses actions sont réservés au rôle Utilisateur.
Flight::route('GET /cart/panel', ['CartController', 'panel'])->addMiddleware($buyer);
Flight::route('POST /cart/add', ['CartController', 'add'])->addMiddleware($buyer);
Flight::route('POST /cart/update', ['CartController', 'update'])->addMiddleware($buyer);
Flight::route('POST /cart/remove', ['CartController', 'remove'])->addMiddleware($buyer);

// Comptes connectés : les contrôleurs limitent aussi les données au propriétaire.
Flight::route('GET /profil', ['AuthController', 'profile'])->addMiddleware($member);
Flight::route('POST /profil/modifier', ['AuthController', 'modifierProfil'])->addMiddleware($member);
Flight::route('POST /profil/mot-de-passe', ['AuthController', 'modifierMotDePasse'])->addMiddleware($member);
Flight::route('GET /bibliotheque', ['AuthController', 'bibliotheque'])->addMiddleware($member);
Flight::route('POST /logout', ['AuthController', 'logout'])->addMiddleware($member);
Flight::route('GET /orders', ['OrderController', 'index'])->addMiddleware($member);
Flight::route('GET /orders/@id/details', ['OrderController', 'details'])->addMiddleware($orderDetails);
Flight::route('GET /orders/@id/edit', ['OrderController', 'edit'])->addMiddleware($member);
Flight::route('POST /orders/@id/edit', ['OrderController', 'update'])->addMiddleware($member);
Flight::route('POST /orders/@id/cancel', ['OrderController', 'cancel'])->addMiddleware($member);
Flight::route('POST /orders/@id/pay', ['OrderController', 'pay'])->addMiddleware($checkout);
Flight::route('POST /orders', ['CartController', 'finaliserCommande'])->addMiddleware($buyer);
Flight::route('GET /orders/@id', ['OrderController', 'show'])->addMiddleware($member);

// Gestion des clients : gestionnaire et administrateur, sur chaque route GET et POST.
Flight::route('GET /customers', ['CustomerController', 'index'])->addMiddleware($staff);
Flight::route('GET /customers/new', ['CustomerController', 'form'])->addMiddleware($staff);
Flight::route('POST /customers/new', ['CustomerController', 'save'])->addMiddleware($staff);
Flight::route('GET /customers/@id', ['CustomerController', 'detail'])->addMiddleware($staff);
Flight::route('GET /customers/@id/edit', ['CustomerController', 'form'])->addMiddleware($staff);
Flight::route('POST /customers/@id/edit', ['CustomerController', 'save'])->addMiddleware($staff);
Flight::route('POST /customers/@id/delete', ['CustomerController', 'delete'])->addMiddleware($staff);
