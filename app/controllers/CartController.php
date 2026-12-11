<?php
class CartController {
    private static function ajax() {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    private static function changed() {
        if (self::ajax()) Flight::json(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
        else Flight::redirect('/games#cartDrawer', 303);
    }

    private static function stockError($message, $status = 409) {
        if (self::ajax()) Flight::json(['success' => false, 'error' => $message], $status);
        else {
            $_SESSION['cart_error'] = $message;
            Flight::redirect('/games#cartDrawer', 303);
        }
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

    private static function instantanePanier() {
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

    public static function panel() {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $snapshot = self::instantanePanier();
            foreach ($snapshot['missing'] as $id) unset($_SESSION['cart'][$id]);
            if ($snapshot['missing']) unset($_SESSION['checkout_token']);
            $_SESSION['checkout_token'] ??= bin2hex(random_bytes(32));
            Flight::render('partials/cart-content', array_merge($snapshot, [
                'cartContext' => 'drawer',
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
            $quantity = ($_SESSION['cart'][$id] ?? 0) + 1;
            if ($quantity > 99 || $quantity > (int)$product['stock']) {
                self::stockError('Stock insuffisant pour « ' . $product['nom_product'] . ' ».');
                return;
            }
            $_SESSION['cart'][$id] = $quantity;
            unset($_SESSION['checkout_token']);
            self::changed();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            if (self::ajax()) Flight::json(['success' => false, 'error' => 'Le jeu ne peut pas être ajouté pour le moment.'], 503);
            else {
                $_SESSION['cart_error'] = 'Le jeu ne peut pas être ajouté pour le moment.';
                Flight::redirect('/games#cartDrawer', 303);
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
            try {
                $product = (new ProductRepository(Flight::db()))->find($id);
                if (!$product || $quantity > (int)$product['stock']) {
                    self::stockError('Quantité indisponible. Actualisez le panier.');
                    return;
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                self::stockError('Le stock ne peut pas être vérifié. Réessayez.', 503);
                return;
            }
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

    public static function finaliserCommande() {
        Flight::response()->header('Cache-Control', 'no-store');
        $csrf = Flight::request()->data->csrf_token;
        if (!is_string($csrf) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
            OutilsCrud::afficherErreur(403, 'Commande non confirmée', 'Formulaire expiré. Rechargez le panier.');
            return;
        }
        try {
            $user = Flight::get('auth.user');
            $userId = (int)$user['id_user'];
            $token = Flight::request()->data->checkout_token;
            if (is_string($token) && isset($_SESSION['checkout_results'][$token]) && $_SESSION['checkout_results'][$token]['user_id'] === (int)$userId) {
                Flight::redirect($_SESSION['checkout_results'][$token]['response']['url'], 303);
                return;
            }
            $cart = $_SESSION['cart'] ?? [];
            if (!$cart) {
                OutilsCrud::afficherErreur(422, 'Commande non confirmée', 'Votre panier est vide.');
                return;
            }
            if (!is_string($token) || !isset($_SESSION['checkout_token']) || !hash_equals($_SESSION['checkout_token'], $token)) {
                OutilsCrud::afficherErreur(409, 'Commande non confirmée', 'Le panier a changé. Rechargez la page.');
                return;
            }
            $order = (new OrderRepository(Flight::db()))->createFromCart($user, $cart);
            $response = [
                'success' => true,
                'payment' => false,
                'order_id' => $order['id'],
                'reference' => 'CMD-' . str_pad((string)$order['id'], 5, '0', STR_PAD_LEFT),
                'total' => ProductPresentation::formaterPrix($order['total']),
                'url' => '/orders/' . $order['id'],
            ];
            $_SESSION['cart'] = [];
            unset($_SESSION['checkout_token']);
            $_SESSION['checkout_results'][$token] = ['user_id' => (int)$userId, 'response' => $response];
            $_SESSION['checkout_results'] = array_slice($_SESSION['checkout_results'], -5, null, true);
            Flight::redirect($response['url'], 303);
        } catch (DomainException $e) {
            OutilsCrud::afficherErreur(409, 'Commande non confirmée', $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Commande non confirmée', 'La commande a échoué. Votre panier est conservé.');
        }
    }
}
