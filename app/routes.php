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
require_once __DIR__ . '/services/RequestReplay.php';
require_once __DIR__ . '/services/ProductPresentation.php';
require_once __DIR__ . '/services/OutilsCrud.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/UserPreferenceRepository.php';
require_once __DIR__ . '/repositories/PasswordResetRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/repositories/StockRepository.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/repositories/DashboardRepository.php';
require_once __DIR__ . '/repositories/TrashRepository.php';
require_once __DIR__ . '/middlewares/AuthMiddleware.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/AdminUserController.php';
require_once __DIR__ . '/controllers/TrashController.php';

$member = new AuthMiddleware();
$staff = new AuthMiddleware(['Gestionnaire', 'Admin']);
$admin = new AuthMiddleware(['Admin']);
$orderDetails = new AuthMiddleware(['Utilisateur', 'Gestionnaire', 'Admin'], true);
$buyer = new AuthMiddleware(['Utilisateur']);
$checkout = new AuthMiddleware(['Utilisateur'], true);
$post = static function (string $path, callable $handler, array $middleware = []): void {
    $route = Flight::route('POST ' . $path, RequestReplay::wrap($path, $handler));
    foreach ($middleware as $item) $route->addMiddleware($item);
};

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
Flight::route('GET /corbeille', ['TrashController', 'index'])->addMiddleware($staff);
$post('/corbeille/@type/@id/restaurer', ['TrashController', 'restore'], [$staff]);
$post('/corbeille/@type/@id/supprimer-definitivement', ['TrashController', 'deletePermanently'], [$admin]);
require_once __DIR__ . '/controllers/ManagementController.php';
Flight::route('GET /gestion', ['ManagementController', 'index'])->addMiddleware($staff);
Flight::route('GET /gestion/comptes', ['AdminUserController', 'index'])->addMiddleware($admin);
Flight::route('GET /gestion/comptes/nouveau', ['AdminUserController', 'form'])->addMiddleware($admin);
$post('/gestion/comptes', ['AdminUserController', 'save'], [$admin]);
Flight::route('GET /gestion/comptes/@id/modifier', ['AdminUserController', 'form'])->addMiddleware($admin);
$post('/gestion/comptes/@id/modifier', ['AdminUserController', 'save'], [$admin]);
$post('/gestion/comptes/@id/supprimer', ['AdminUserController', 'delete'], [$admin]);
Flight::route('GET /gestion/jeux', ['ManagementController', 'games']);
Flight::route('GET /gestion/jeux/nouveau', ['ManagementController', 'newGame']);
$post('/gestion/jeux', ['ManagementController', 'createGame']);
Flight::route('GET /gestion/jeux/@id/modifier', ['ManagementController', 'editGame']);
$post('/gestion/jeux/@id/modifier', ['ManagementController', 'updateGame']);
$post('/gestion/jeux/@id/supprimer', ['ManagementController', 'deleteGame'], [$staff]);
Flight::route('GET /gestion/categories', ['ManagementController', 'categories']);
$post('/gestion/categories', ['ManagementController', 'createCategory']);
Flight::route('GET /gestion/categories/@id/modifier', ['ManagementController', 'editCategory']);
$post('/gestion/categories/@id/modifier', ['ManagementController', 'updateCategory']);
$post('/gestion/categories/@id/supprimer', ['ManagementController', 'deleteCategory'], [$staff]);
Flight::route('GET /gestion/platformes', ['ManagementController', 'platforms']);
$post('/gestion/platformes', ['ManagementController', 'createPlatform'], [$staff]);
Flight::route('GET /gestion/platformes/@id/modifier', ['ManagementController', 'editPlatform']);
$post('/gestion/platformes/@id/modifier', ['ManagementController', 'updatePlatform']);
$post('/gestion/platformes/@id/supprimer', ['ManagementController', 'deletePlatform'], [$staff]);
Flight::route('GET /register', ['AuthController', 'showRegister']);
$post('/register', ['AuthController', 'postRegister']);
Flight::route('GET /register/confirmation', ['AuthController', 'showRegistrationConfirmation']);
$post('/register/confirmation', ['AuthController', 'confirmRegistration']);
Flight::route('GET /login', ['AuthController', 'showLogin']);
$post('/login', ['AuthController', 'postLogin']);
Flight::route('GET /forgot-password', ['AuthController', 'showForgot']);
$post('/forgot-password', ['AuthController', 'postForgot']);
Flight::route('GET /reset-password', ['AuthController', 'showReset']);
$post('/reset-password', ['AuthController', 'postReset']);

// Le panier et ses actions sont réservés au rôle Utilisateur.
Flight::route('GET /cart/panel', ['CartController', 'panel'])->addMiddleware($buyer);
$post('/cart/add', ['CartController', 'add'], [$buyer]);
$post('/cart/update', ['CartController', 'update'], [$buyer]);
$post('/cart/remove', ['CartController', 'remove'], [$buyer]);

// Comptes connectés : les contrôleurs limitent aussi les données au propriétaire.
Flight::route('GET /profil', ['AuthController', 'profile'])->addMiddleware($member);
$post('/profil/modifier', ['AuthController', 'modifierProfil'], [$member]);
$post('/profil/mot-de-passe', ['AuthController', 'modifierMotDePasse'], [$member]);
$post('/profil/preferences', ['AuthController', 'modifierPreferences'], [$member]);
Flight::route('GET /bibliotheque', ['AuthController', 'bibliotheque'])->addMiddleware($member);
$post('/logout', ['AuthController', 'logout'], [$member]);
Flight::route('GET /orders', ['OrderController', 'index'])->addMiddleware($member);
Flight::route('GET /orders/@id/details', ['OrderController', 'details'])->addMiddleware($orderDetails);
Flight::route('GET /orders/@id/edit', ['OrderController', 'edit'])->addMiddleware($member);
$post('/orders/@id/edit', ['OrderController', 'update'], [$member]);
$post('/orders/@id/cancel', ['OrderController', 'cancel'], [$member]);
$post('/orders/@id/pay', ['OrderController', 'pay'], [$checkout]);
$post('/orders', ['CartController', 'finaliserCommande'], [$buyer]);
Flight::route('GET /orders/@id', ['OrderController', 'show'])->addMiddleware($member);

// Gestion des clients : gestionnaire et administrateur, sur chaque route GET et POST.
Flight::route('GET /customers', ['CustomerController', 'index'])->addMiddleware($staff);
Flight::route('GET /customers/new', ['CustomerController', 'form'])->addMiddleware($staff);
$post('/customers/new', ['CustomerController', 'save'], [$staff]);
Flight::route('GET /customers/@id', ['CustomerController', 'detail'])->addMiddleware($staff);
Flight::route('GET /customers/@id/edit', ['CustomerController', 'form'])->addMiddleware($staff);
$post('/customers/@id/edit', ['CustomerController', 'save'], [$staff]);
$post('/customers/@id/delete', ['CustomerController', 'delete'], [$staff]);
