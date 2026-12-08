<?php
class CustomerController {
    private static function error($status, $message) {
        Flight::response()->status($status);
        Flight::render('error', ['title' => 'Gestion des clients', 'message' => $message]);
    }
    private static function run($action) {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $id = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$id) { Flight::redirect('/login'); return; }
            $user = (new UserRepository(Flight::db()))->findById($id);
            if (!$user || !in_array($user['role'], ['Gestionnaire','Admin'], true)) { self::error(403, 'Ce compte ne peut pas gérer les clients.'); return; }
            $_SESSION['user'] = $user;
            $action(new CustomerRepository(Flight::db()));
        } catch (DomainException $e) {
            self::error(409, $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Opération indisponible. Réessayez dans quelques instants.');
        }
    }
    private static function csrf() {
        $token = Flight::request()->data->csrf_token;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) { self::error(403, 'Formulaire expiré. Rechargez la page.'); return false; }
        return true;
    }
    private static function customer($repo, $id) {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $customer = $id ? $repo->find($id) : false;
        if (!$customer) self::error(404, 'Client introuvable.');
        return $customer;
    }
    public static function index() {
        self::run(function ($repo) {
            $page = filter_var(Flight::request()->query->page ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
            Flight::render('customers', array_merge($repo->listing($page), ['notice' => $_SESSION['customer_notice'] ?? '']));
            unset($_SESSION['customer_notice']);
        });
    }
    public static function form($id = null) {
        self::run(function ($repo) use ($id) {
            $customer = $id !== null ? self::customer($repo, $id) : ['nom_customer' => '', 'id_user' => '', 'orders_count' => 0];
            if (!$customer) return;
            Flight::render('customer-form', ['customer' => $customer, 'users' => $repo->users(), 'errors' => []]);
        });
    }
    public static function save($id = null) {
        self::run(function ($repo) use ($id) {
            if (!self::csrf()) return;
            $customer = $id !== null ? self::customer($repo, $id) : ['orders_count' => 0];
            if (!$customer) return;
            $input = Flight::request()->data;
            $name = is_string($input->nom_customer) ? trim($input->nom_customer) : '';
            $userId = filter_var($input->id_user, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $errors = [];
            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors['nom_customer'] = 'Le nom doit contenir entre 2 et 100 caractères.';
            if (!$userId || !(new UserRepository(Flight::db()))->findById($userId)) $errors['id_user'] = 'Choisissez un compte existant.';
            if ($errors) {
                Flight::response()->status(422);
                $customer['nom_customer'] = $name;
                $customer['id_user'] = $userId ?: '';
                Flight::render('customer-form', ['customer' => $customer, 'users' => $repo->users(), 'errors' => $errors]);
                return;
            }
            $repo->save($id === null ? null : (int)$customer['id_customer'], $name, $userId);
            $_SESSION['customer_notice'] = $id === null ? 'Client créé.' : 'Client modifié.';
            Flight::redirect('/customers', 303);
        });
    }
    public static function delete($id) {
        self::run(function ($repo) use ($id) {
            if (!self::csrf()) return;
            $customer = self::customer($repo, $id);
            if (!$customer) return;
            if (Flight::request()->data->confirm !== '1') { self::error(400, 'Confirmez la suppression du client.'); return; }
            $repo->delete((int)$customer['id_customer']);
            $_SESSION['customer_notice'] = 'Client supprimé.';
            Flight::redirect('/customers', 303);
        });
    }
}
