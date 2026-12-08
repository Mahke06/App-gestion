<?php
class CartController {
    private static function ajax() {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    private static function changed() {
        if (self::ajax()) Flight::json(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
        else Flight::redirect('/cart', 303);
    }

    private static function token() {
        $token = Flight::request()->data->csrf_token;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            if (self::ajax()) Flight::json(['success' => false, 'error' => 'Formulaire expiré. Rechargez la page.'], 403);
            else {
                Flight::response()->status(403);
                Flight::render('error', ['title' => 'Formulaire expiré', 'message' => 'Rechargez la page avant de réessayer.']);
            }
            return false;
        }
        return true;
    }

    private static function snapshot() {
        $cart = $_SESSION['cart'] ?? [];
        $products = (new ProductRepository(Flight::db()))->findMany(array_keys($cart));
        $lines = [];
        $missing = [];
        $total = 0;
        foreach ($cart as $id => $quantity) {
            if (!isset($products[$id])) { $missing[] = $id; continue; }
            $product = $products[$id];
            $product['quantity'] = (int)$quantity;
            $product['subtotal'] = $product['quantity'] * (float)$product['prix'];
            $lines[] = $product;
            $total += $product['subtotal'];
        }
        return compact('lines', 'total', 'missing');
    }

    public static function index() { self::renderCart(false); }

    public static function panel() { self::renderCart(true); }

    private static function renderCart($panel) {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $snapshot = self::snapshot();
            foreach ($snapshot['missing'] as $id) unset($_SESSION['cart'][$id]);
            if ($snapshot['missing']) unset($_SESSION['checkout_token']);
            $_SESSION['checkout_token'] ??= bin2hex(random_bytes(32));
            Flight::render($panel ? 'partials/cart-content' : 'cart', array_merge($snapshot, [
                'cartContext' => (Flight::request()->query->context === 'page') ? 'page' : 'drawer',
                'error' => $_SESSION['cart_error'] ?? '',
                'checkoutToken' => $_SESSION['checkout_token'],
            ]));
            unset($_SESSION['cart_error']);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', ['title' => 'Panier indisponible', 'message' => 'Réessayez dans quelques instants.']);
        }
    }

    public static function add() {
        if (!self::token()) return;
        $id = filter_var(Flight::request()->data->product_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        try {
            $product = $id ? (new ProductRepository(Flight::db()))->find($id) : false;
            if (!$product) {
                if (self::ajax()) Flight::json(['success' => false, 'error' => 'Ce jeu ne peut pas être ajouté au panier.'], 404);
                else {
                    Flight::response()->status(404);
                    Flight::render('error', ['title' => 'Jeu introuvable', 'message' => 'Ce jeu ne peut pas être ajouté au panier.']);
                }
                return;
            }
            $_SESSION['cart'][$id] = min(99, ($_SESSION['cart'][$id] ?? 0) + 1);
            unset($_SESSION['checkout_token']);
            self::changed();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            if (self::ajax()) Flight::json(['success' => false, 'error' => 'Le jeu ne peut pas être ajouté pour le moment.'], 503);
            else {
                $_SESSION['cart_error'] = 'Le jeu ne peut pas être ajouté pour le moment.';
                Flight::redirect('/cart', 303);
            }
        }
    }

    public static function update() {
        if (!self::token()) return;
        $id = filter_var(Flight::request()->data->product_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $quantity = filter_var(Flight::request()->data->quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
        if (!$id || !$quantity || !isset($_SESSION['cart'][$id])) {
            if (self::ajax()) {
                Flight::json(['success' => false, 'error' => 'Choisissez une quantité entre 1 et 99.'], 400);
                return;
            }
            $_SESSION['cart_error'] = 'Choisissez une quantité entre 1 et 99.';
        } else {
            $_SESSION['cart'][$id] = $quantity;
            unset($_SESSION['checkout_token']);
        }
        self::changed();
    }

    public static function remove() {
        if (!self::token()) return;
        $id = filter_var(Flight::request()->data->product_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id) unset($_SESSION['cart'][$id]);
        unset($_SESSION['checkout_token']);
        self::changed();
    }

    public static function checkout() {
        Flight::response()->header('Cache-Control', 'no-store');
        $csrf = Flight::request()->data->csrf_token;
        if (!is_string($csrf) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
            Flight::json(['success' => false, 'error' => 'Formulaire expiré. Rechargez le panier.'], 403);
            return;
        }
        try {
            $userId = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $user = $userId ? (new UserRepository(Flight::db()))->findById($userId) : false;
            if (!$user) {
                Flight::json(['success' => false, 'error' => 'Connectez-vous pour payer.', 'login_url' => '/login?next=cart'], 401);
                return;
            }
            if (!in_array($user['role'], ['Utilisateur', 'Gestionnaire', 'Admin'], true)) {
                Flight::json(['success' => false, 'error' => 'Ce compte ne peut pas passer de commande.'], 403);
                return;
            }
            $token = Flight::request()->data->checkout_token;
            if (is_string($token) && isset($_SESSION['checkout_results'][$token]) && $_SESSION['checkout_results'][$token]['user_id'] === (int)$userId) {
                Flight::json($_SESSION['checkout_results'][$token]['response']);
                return;
            }
            $cart = $_SESSION['cart'] ?? [];
            if (!$cart) {
                Flight::json(['success' => false, 'error' => 'Votre panier est vide.'], 422);
                return;
            }
            if (!is_string($token) || !isset($_SESSION['checkout_token']) || !hash_equals($_SESSION['checkout_token'], $token)) {
                Flight::json(['success' => false, 'error' => 'Le panier a changé. Rechargez la page.'], 409);
                return;
            }
            $order = (new OrderRepository(Flight::db()))->createFromCart($user, $cart);
            $response = [
                'success' => true,
                'payment' => true,
                'simulated' => true,
                'order_id' => $order['id'],
                'reference' => 'CMD-' . str_pad((string)$order['id'], 5, '0', STR_PAD_LEFT),
                'total' => ProductPresentation::formaterPrix($order['total']),
                'url' => '/orders?order=' . $order['id'],
            ];
            $_SESSION['cart'] = [];
            unset($_SESSION['checkout_token']);
            $_SESSION['checkout_results'][$token] = ['user_id' => (int)$userId, 'response' => $response];
            $_SESSION['checkout_results'] = array_slice($_SESSION['checkout_results'], -5, null, true);
            Flight::json($response);
        } catch (DomainException $e) {
            Flight::json(['success' => false, 'error' => $e->getMessage()], 409);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::json(['success' => false, 'error' => 'Le paiement simulé a échoué. Votre panier est conservé.'], 503);
        }
    }
}
