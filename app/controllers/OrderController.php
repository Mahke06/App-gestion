<?php

class OrderController
{
    private static function filterDate($value, DateTimeZone $timezone)
    {
        if (!is_string($value) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) {
            return false;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);

        if ($date && $date->format('Y-m-d') === $value) {
            return $date;
        }

        return false;
    }

    public static function index()
    {
        try {
            $viewer = Flight::get('auth.user');
            $manager = in_array($viewer['role'], ['Gestionnaire', 'Admin'], true);

            $input = Flight::request()->query->getData();
            $requestedOrder = Helper::id($input['order'] ?? null);

            if ($requestedOrder) {
                Flight::redirect('/orders/' . $requestedOrder, 302);
                return;
            }

            $repo = new OrderModel(Flight::db());
            $statuses = $repo->statuses();
            $clients = [];
            if ($manager) {
                $clients = $repo->filterCustomers();
            }
            $errors = [];

            $timezone = new DateTimeZone('Indian/Antananarivo');
            $utc = new DateTimeZone('UTC');

            $start = false;
            $end = false;

            foreach (['start', 'end'] as $key) {
                if (($input[$key] ?? '') === '') {
                    continue;
                }

                $date = self::filterDate($input[$key], $timezone);

                if (!$date) {
                    $errors[] = 'Choisissez des dates valides.';
                }

                if ($key === 'start') {
                    $start = $date;
                } else {
                    $end = $date;
                }
            }

            if ($start && $end && $start > $end) {
                $errors[] = 'La date de début doit être avant la date de fin.';
            }

            $status = null;
            if (($input['status'] ?? '') !== '') {
                $status = Helper::id($input['status']);
                $statusIds = array_map('intval', array_column($statuses, 'id_statut'));

                if (!$status || !in_array($status, $statusIds, true)) {
                    $errors[] = 'Choisissez un statut de la liste.';
                }
            }

            $client = null;
            if ($manager && ($input['client'] ?? '') !== '') {
                $client = Helper::id($input['client']);
                $clientIds = array_map('intval', array_column($clients, 'id_customer'));

                if (!$client || !in_array($client, $clientIds, true)) {
                    $errors[] = 'Choisissez un client de la liste.';
                }
            }

            $sort = 'date_desc';
            if (is_string($input['sort'] ?? null)) {
                $sort = $input['sort'];
            }
            $allowedSorts = ['date_desc', 'date_asc', 'amount_asc', 'amount_desc'];

            if (!in_array($sort, $allowedSorts, true)) {
                $sort = 'date_desc';
            }

            $startValue = '';
            if ($start) {
                $startValue = $start->format('Y-m-d');
            }

            $endValue = '';
            if ($end) {
                $endValue = $end->format('Y-m-d');
            }

            $filters = [
                'start' => $startValue,
                'end' => $endValue,
                'status' => $status,
                'client' => $client,
                'sort' => $sort,
            ];

            $page = Helper::id($input['page'] ?? 1);
            if (!$page) {
                $page = 1;
            }

            if ($errors) {
                Flight::response()->status(422);
                $result = ['orders' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
            } else {
                $scopeUserId = null;
                if (!$manager) {
                    $scopeUserId = (int) $viewer['id_user'];
                }

                $from = null;
                if ($start) {
                    $from = $start->setTimezone($utc)->format('Y-m-d H:i:s');
                }

                $until = null;
                if ($end) {
                    $until = $end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
                }

                $result = $repo->listing($scopeUserId, $page, [
                    'from' => $from,
                    // La date de fin est incluse, jusqu'à minuit le lendemain en heure locale.
                    'until' => $until,
                    'status' => $status,
                    'client' => $client,
                    'sort' => $sort,
                ]);
            }

            Flight::render('orders', array_merge($result, [
                'manager' => $manager,
                'filters' => $filters,
                'statuses' => $statuses,
                'clients' => $clients,
                'filterError' => implode(' ', array_unique($errors)),
                'hasFilters' => (bool) ($start || $end || $status || $client || $sort !== 'date_desc'),
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());

            Flight::response()->status(503);
            Flight::render('error', [
                'title' => 'Commandes indisponibles',
                'message' => 'Réessayez dans quelques instants.',
            ]);
        }
    }

    public static function show($id)
    {
        try {
            $id = Helper::id($id);
            $repo = new OrderModel(Flight::db());

            $order = false;
            if ($id) {
                $order = $repo->find($id, self::ownerScope());
            }

            if (!$order) {
                Helper::error(404, 'Commande introuvable', 'Cette commande est indisponible.');
                return;
            }

            $total = $order['total'];
            $lines = [];

            foreach ($order['lines'] as $line) {
                $line['quantity'] = (int) $line['qte'];
                $line['prix'] = $line['prix_unitaire'];
                $line['subtotal'] = $line['quantity'] * (float) $line['prix_unitaire'];
                $lines[] = $line;
            }

            Flight::render('order-confirmation', [
                'order' => $order,
                'lines' => $lines,
                'total' => $total,
                'statusHistory' => $repo->historiqueStatuts((int) $id),
                'reference' => 'CMD-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT),
                'canPay' => Flight::get('auth.user')['role'] === 'Utilisateur',
                'notice' => Helper::flash('order_notice'),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Commande indisponible', 'Réessayez dans quelques instants.');
        }
    }

    private static function ownerScope()
    {
        $user = Flight::get('auth.user');

        if (in_array($user['role'], ['Gestionnaire', 'Admin'], true)) {
            return null;
        }

        return (int) $user['id_user'];
    }

    public static function edit($id)
    {
        try {
            $id = Helper::id($id);

            $order = false;
            if ($id) {
                $order = (new OrderModel(Flight::db()))->find($id, self::ownerScope());
            }

            if (!$order) {
                Helper::error(404, 'Commande introuvable', 'Cette commande est indisponible.');
                return;
            }

            if ($order['statut'] !== 'En attente') {
                Helper::error(409, 'Modification impossible', 'Cette commande ne peut plus être modifiée.');
                return;
            }

            Flight::render('order-edit', ['order' => $order]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Commande indisponible', 'Réessayez dans quelques instants.');
        }
    }

    public static function update($id)
    {
        self::action($id, 'modifier');
    }

    public static function cancel($id)
    {
        self::action($id, 'annuler');
    }

    public static function pay($id)
    {
        self::action($id, 'payer');
    }

    private static function action($id, $action)
    {
        $json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

        $fail = function ($message, $status) use ($json) {
            if ($json) {
                Flight::json([
                    'success' => false,
                    'error' => $message,
                ], $status);
                return;
            }

            Helper::error($status, 'Action impossible', $message);
        };

        $id = Helper::id($id);
        if (!$id) {
            $fail('Commande introuvable.', 404);
            return;
        }

        $input = Flight::request()->data->getData();
        $token = $input['csrf_token'] ?? null;

        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $fail('Formulaire expiré. Rechargez la page.', 403);
            return;
        }

        if ($action !== 'modifier' && ($input['confirmation'] ?? '') !== '1') {
            $fail('Confirmez cette action.', 422);
            return;
        }

        $quantities = $input['quantities'] ?? [];
        if (!is_array($quantities)) {
            $fail('Quantités invalides.', 422);
            return;
        }

        try {
            $repo = new OrderModel(Flight::db());
            $scope = self::ownerScope();

            if (!$repo->find((int) $id, $scope)) {
                $fail('Commande introuvable.', 404);
                return;
            }

            $actorId = (int) Flight::get('auth.user')['id_user'];
            $result = $repo->modifier((int) $id, $scope, $quantities, $action, $actorId);

            if ($json) {
                Flight::json([
                    'success' => true,
                    'payment' => $action === 'payer',
                    'order_id' => (int) $id,
                    'reference' => 'CMD-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT),
                    'total' => Helper::prix($result['total']),
                ]);
                return;
            }

            if ($action === 'annuler') {
                $_SESSION['order_notice'] = 'Commande annulée.';
            } else {
                $_SESSION['order_notice'] = 'Commande modifiée.';
            }

            Flight::redirect('/orders/' . (int) $id, 303);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $fail('Action non enregistrée. Réessayez.', 503);
        } catch (Exception $e) {
            $fail($e->getMessage(), 409);
        }
    }

    public static function details($id)
    {
        Flight::response()->header('Cache-Control', 'no-store');

        try {
            $viewer = Flight::get('auth.user');
            $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $manager = in_array($viewer['role'], ['Gestionnaire', 'Admin'], true);

            $repo = new OrderModel(Flight::db());

            $scopeUserId = null;
            if (!$manager) {
                $scopeUserId = (int) $viewer['id_user'];
            }

            $order = false;
            if ($id) {
                $order = $repo->find($id, $scopeUserId);
            }

            if (!$order) {
                Flight::json(['error' => 'Commande introuvable.'], 404);
                return;
            }

            $total = $order['total'];
            $lines = [];

            foreach ($order['lines'] as $line) {
                $amount = (int) $line['qte'] * (float) $line['prix_unitaire'];

                $lines[] = [
                    'product_id' => (int) $line['id_product'],
                    'name' => $line['nom_product'],
                    'platform' => $line['nom_platforme'],
                    'quantity' => (int) $line['qte'],
                    'available' => (bool) $line['disponible'],
                    'unit_price' => Helper::prix($line['prix_unitaire']),
                    'total' => Helper::prix($amount),
                ];
            }

            $data = [
                'reference' => 'CMD-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT),
                'id_statut' => (int) $order['id_statut'],
                'statut' => $order['statut'],
                'created_at' => $order['created_at'],
                'pending' => $order['statut'] === 'En attente',
                'can_pay' => !$manager,
                'csrf_token' => $_SESSION['csrf_token'],
                'lines' => $lines,
                'status_history' => $repo->historiqueStatuts((int) $id),
                'total' => Helper::prix($total),
            ];

            if ($manager) {
                $data['customer'] = [
                    'name' => $order['nom_customer'],
                    'email' => $order['email'],
                ];
            }

            Flight::json($data);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::json(['error' => 'Les détails sont indisponibles. Réessayez.'], 503);
        }
    }
}
