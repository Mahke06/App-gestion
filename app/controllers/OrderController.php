<?php
class OrderController {
    private static function viewer($json = false) {
        $id = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            if ($json) Flight::json(['error' => 'Connectez-vous pour consulter vos commandes.'], 401);
            else Flight::redirect('/login');
            return null;
        }
        $user = (new UserRepository(Flight::db()))->findById($id);
        if (!$user || !in_array($user['role'], ['Utilisateur', 'Gestionnaire', 'Admin'], true)) {
            if ($json) Flight::json(['error' => 'Accès indisponible.'], 403);
            else {
                Flight::response()->status(403);
                Flight::render('error', ['title' => 'Accès indisponible', 'message' => 'Ce compte ne peut pas consulter les commandes.']);
            }
            return null;
        }
        $_SESSION['user'] = $user;
        return $user;
    }

    public static function index() {
        try {
            $viewer = self::viewer();
            if (!$viewer) return;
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

    public static function details($id) {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $viewer = self::viewer(true);
            if (!$viewer) return;
            $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $manager = in_array($viewer['role'], ['Gestionnaire', 'Admin'], true);
            $order = $id ? (new OrderRepository(Flight::db()))->find($id, $manager ? null : (int)$viewer['id_user']) : false;
            if (!$order) {
                Flight::json(['error' => 'Commande introuvable.'], 404);
                return;
            }
            $total = 0;
            $lines = [];
            foreach ($order['lines'] as $line) {
                $amount = (int)$line['qte'] * (float)$line['prix_unitaire'];
                $total += $amount;
                $lines[] = [
                    'product_id' => (int)$line['id_product'],
                    'name' => $line['nom_product'],
                    'platform' => $line['nom_platforme'],
                    'quantity' => (int)$line['qte'],
                    'unit_price' => ProductPresentation::formaterPrix($line['prix_unitaire']),
                    'total' => ProductPresentation::formaterPrix($amount),
                ];
            }
            $data = [
                'reference' => 'CMD-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT),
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
