<?php
class OrderController {
    public static function index() {
        try {
            $viewer = Flight::get('auth.user');
            $manager = in_array($viewer['role'], ['Gestionnaire', 'Admin'], true);
            $page = filter_var(Flight::request()->query->page ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
            $result = (new OrderRepository(Flight::db()))->listing($manager ? null : (int)$viewer['id_user'], $page);
            Flight::render('orders', array_merge($result, ['manager' => $manager]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', ['title' => 'Commandes indisponibles', 'message' => 'Réessayez dans quelques instants.']);
        }
    }

    public static function show($id) {
        try {
            $id = OutilsCrud::entierPositif($id);
            $order = $id ? (new OrderRepository(Flight::db()))->find($id, self::ownerScope()) : false;
            if (!$order) { OutilsCrud::afficherErreur(404, 'Commande introuvable', 'Cette commande est indisponible.'); return; }
            $total = $order['total'];
            $lines = [];
            foreach ($order['lines'] as $line) {
                $line['quantity'] = (int)$line['qte'];
                $line['prix'] = $line['prix_unitaire'];
                $line['subtotal'] = $line['quantity'] * (float)$line['prix_unitaire'];
                $lines[] = $line;
            }
            Flight::render('order-confirmation', [
                'order' => $order, 'lines' => $lines, 'total' => $total,
                'reference' => 'CMD-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT),
                'canPay' => Flight::get('auth.user')['role'] === 'Utilisateur',
                'notice' => OutilsCrud::recupererNotification('order_notice'),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Commande indisponible', 'Réessayez dans quelques instants.');
        }
    }

    private static function ownerScope() {
        $user = Flight::get('auth.user');
        return in_array($user['role'], ['Gestionnaire', 'Admin'], true) ? null : (int)$user['id_user'];
    }

    public static function edit($id) {
        try {
            $id = OutilsCrud::entierPositif($id);
            $order = $id ? (new OrderRepository(Flight::db()))->find($id, self::ownerScope()) : false;
            if (!$order) { OutilsCrud::afficherErreur(404, 'Commande introuvable', 'Cette commande est indisponible.'); return; }
            if ($order['statut'] !== 'En attente') { OutilsCrud::afficherErreur(409, 'Modification impossible', 'Cette commande ne peut plus être modifiée.'); return; }
            Flight::render('order-edit', ['order' => $order]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Commande indisponible', 'Réessayez dans quelques instants.');
        }
    }

    public static function update($id) { self::action($id, 'modifier'); }
    public static function cancel($id) { self::action($id, 'annuler'); }
    public static function pay($id) { self::action($id, 'payer'); }

    private static function action($id, $action) {
        $json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
        $fail = function ($message, $status) use ($json) {
            if ($json) Flight::json(['success' => false, 'error' => $message], $status);
            else OutilsCrud::afficherErreur($status, 'Action impossible', $message);
        };
        $id = OutilsCrud::entierPositif($id);
        if (!$id) { $fail('Commande introuvable.', 404); return; }
        $input = Flight::request()->data->getData();
        $token = $input['csrf_token'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $fail('Formulaire expiré. Rechargez la page.', 403); return;
        }
        if ($action !== 'modifier' && ($input['confirmation'] ?? '') !== '1') {
            $fail('Confirmez cette action.', 422); return;
        }
        $quantities = $input['quantities'] ?? [];
        if (!is_array($quantities)) { $fail('Quantités invalides.', 422); return; }
        try {
            $user = Flight::get('auth.user');
            $repo = new OrderRepository(Flight::db());
            $scope = self::ownerScope();
            if (!$repo->find((int)$id, $scope)) { $fail('Commande introuvable.', 404); return; }
            $result = $repo->modifier((int)$id, $scope, $quantities, $action, (int)$user['id_user']);
            if ($json) {
                Flight::json(['success' => true, 'payment' => $action === 'payer', 'order_id' => (int)$id,
                    'reference' => 'CMD-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT),
                    'total' => ProductPresentation::formaterPrix($result['total'])]);
            } else {
                $_SESSION['order_notice'] = $action === 'annuler' ? 'Commande annulée.' : 'Commande modifiée.';
                Flight::redirect('/orders/' . (int)$id, 303);
            }
        } catch (DomainException $e) { $fail($e->getMessage(), 409);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $fail('Action non enregistrée. Réessayez.', 503);
        }
    }

    public static function details($id) {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $viewer = Flight::get('auth.user');
            $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $manager = in_array($viewer['role'], ['Gestionnaire', 'Admin'], true);
            $order = $id ? (new OrderRepository(Flight::db()))->find($id, $manager ? null : (int)$viewer['id_user']) : false;
            if (!$order) {
                Flight::json(['error' => 'Commande introuvable.'], 404);
                return;
            }
            $total = $order['total'];
            $lines = [];
            foreach ($order['lines'] as $line) {
                $amount = (int)$line['qte'] * (float)$line['prix_unitaire'];
                $lines[] = [
                    'product_id' => (int)$line['id_product'],
                    'name' => $line['nom_product'],
                    'platform' => $line['nom_platforme'],
                    'quantity' => (int)$line['qte'],
                    'available' => (bool)$line['disponible'],
                    'unit_price' => ProductPresentation::formaterPrix($line['prix_unitaire']),
                    'total' => ProductPresentation::formaterPrix($amount),
                ];
            }
            $data = [
                'reference' => 'CMD-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT),
                'id_statut' => (int)$order['id_statut'],
                'statut' => $order['statut'],
                'created_at' => $order['created_at'],
                'pending' => $order['statut'] === 'En attente',
                'can_pay' => !$manager,
                'csrf_token' => $_SESSION['csrf_token'],
                'lines' => $lines,
                'total' => ProductPresentation::formaterPrix($total),
            ];
            if ($manager) $data['customer'] = ['name' => $order['nom_customer'], 'email' => $order['email']];
            Flight::json($data);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::json(['error' => 'Les détails sont indisponibles. Réessayez.'], 503);
        }
    }
}
