<?php
class OrderController {
    private static function filterDate($value, DateTimeZone $timezone) {
        if (!is_string($value) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) return false;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);
        return $date && $date->format('Y-m-d') === $value ? $date : false;
    }

    public static function index() {
        try {
            $viewer = Flight::get('auth.user');
            $manager = in_array($viewer['role'], ['Gestionnaire', 'Admin'], true);
            $input = Flight::request()->query->getData();
            $requestedOrder = OutilsCrud::entierPositif($input['order'] ?? null);
            if ($requestedOrder) { Flight::redirect('/orders/' . $requestedOrder, 302); return; }
            $repo = new OrderRepository(Flight::db());
            $statuses = $repo->statuses();
            $clients = $manager ? $repo->filterCustomers() : [];
            $errors = [];
            $timezone = new DateTimeZone('Indian/Antananarivo');
            $utc = new DateTimeZone('UTC');
            $start = $end = false;
            foreach (['start', 'end'] as $key) {
                if (($input[$key] ?? '') === '') continue;
                $date = self::filterDate($input[$key], $timezone);
                if (!$date) $errors[] = 'Choisissez des dates valides.';
                if ($key === 'start') $start = $date;
                else $end = $date;
            }
            if ($start && $end && $start > $end) $errors[] = 'La date de début doit être avant la date de fin.';
            $status = null;
            if (($input['status'] ?? '') !== '') {
                $status = OutilsCrud::entierPositif($input['status']);
                if (!$status || !in_array($status, array_map('intval', array_column($statuses, 'id_statut')), true)) $errors[] = 'Choisissez un statut de la liste.';
            }
            $client = null;
            if ($manager && ($input['client'] ?? '') !== '') {
                $client = OutilsCrud::entierPositif($input['client']);
                if (!$client || !in_array($client, array_map('intval', array_column($clients, 'id_customer')), true)) $errors[] = 'Choisissez un client de la liste.';
            }
            $sort = is_string($input['sort'] ?? null) ? $input['sort'] : 'date_desc';
            if (!in_array($sort, ['date_desc', 'date_asc', 'amount_asc', 'amount_desc'], true)) $sort = 'date_desc';
            $filters = [
                'start' => $start ? $start->format('Y-m-d') : '',
                'end' => $end ? $end->format('Y-m-d') : '',
                'status' => $status, 'client' => $client, 'sort' => $sort,
            ];
            $page = OutilsCrud::entierPositif($input['page'] ?? 1) ?: 1;
            if ($errors) {
                Flight::response()->status(422);
                $result = ['orders' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
            } else {
                $result = $repo->listing($manager ? null : (int)$viewer['id_user'], $page, [
                    'from' => $start ? $start->setTimezone($utc)->format('Y-m-d H:i:s') : null,
                    // La date de fin est incluse, jusqu'à minuit le lendemain en heure locale.
                    'until' => $end ? $end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s') : null,
                    'status' => $status, 'client' => $client, 'sort' => $sort,
                ]);
            }
            Flight::render('orders', array_merge($result, [
                'manager' => $manager, 'filters' => $filters, 'statuses' => $statuses, 'clients' => $clients,
                'filterError' => implode(' ', array_unique($errors)),
                'hasFilters' => (bool)($start || $end || $status || $client || $sort !== 'date_desc'),
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', ['title' => 'Commandes indisponibles', 'message' => 'Réessayez dans quelques instants.']);
        }
    }

    public static function show($id) {
        try {
            $id = OutilsCrud::entierPositif($id);
            $repo = new OrderRepository(Flight::db());
            $order = $id ? $repo->find($id, self::ownerScope()) : false;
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
                'statusHistory' => $repo->historiqueStatuts((int)$id),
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
            $repo = new OrderRepository(Flight::db());
            $scope = self::ownerScope();
            if (!$repo->find((int)$id, $scope)) { $fail('Commande introuvable.', 404); return; }
            $actorId = (int)Flight::get('auth.user')['id_user'];
            $result = $repo->modifier((int)$id, $scope, $quantities, $action, $actorId);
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
            $repo = new OrderRepository(Flight::db());
            $order = $id ? $repo->find($id, $manager ? null : (int)$viewer['id_user']) : false;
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
                'status_history' => $repo->historiqueStatuts((int)$id),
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
