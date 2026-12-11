<?php
class CustomerController {
    private static function error($status, $message) {
        OutilsCrud::afficherErreur($status, 'Gestion des clients', $message);
    }
    private static function run($action) {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $action(new CustomerRepository(Flight::db()));
        } catch (DomainException $e) {
            self::error(409, $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Opération indisponible. Réessayez dans quelques instants.');
        }
    }
    private static function customer($repo, $id) {
        $id = OutilsCrud::entierPositif($id);
        $customer = $id ? $repo->find($id) : false;
        if (!$customer) self::error(404, 'Client introuvable.');
        return $customer;
    }
    public static function index() {
        self::run(function ($repo) {
            $page = filter_var(Flight::request()->query->page ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
            Flight::render('customers', array_merge($repo->listing($page), [
                'notice' => OutilsCrud::recupererNotification('customer_notice'),
            ]));
        });
    }
    public static function form($id = null) {
        self::run(function ($repo) use ($id) {
            $customer = $id !== null ? self::customer($repo, $id) : ['nom_customer' => '', 'id_user' => '', 'orders_count' => 0];
            if (!$customer) return;
            Flight::render('customer-form', ['customer' => $customer, 'users' => $repo->users(), 'errors' => []]);
        });
    }
    public static function detail($id) {
        self::run(function ($repo) use ($id) {
            $id = OutilsCrud::entierPositif($id);
            $customer = $id ? $repo->detail($id) : null;
            if (!$customer) {
                self::error(404, 'Client introuvable.');
                return;
            }
            Flight::render('customer-detail', ['title' => 'Détail du client', 'customer' => $customer]);
        });
    }
    public static function save($id = null) {
        self::run(function ($repo) use ($id) {
            if (!OutilsCrud::verifierJetonCsrf('Gestion des clients', 'Formulaire expiré. Rechargez la page.')) return;
            $customer = $id !== null ? self::customer($repo, $id) : ['orders_count' => 0];
            if (!$customer) return;
            $input = Flight::request()->data->getData();
            $name = OutilsCrud::texte($input['nom_customer'] ?? null);
            $userId = OutilsCrud::entierPositif($input['id_user'] ?? null);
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
            $repo->save($id === null ? null : (int)$customer['id_customer'], $name, $userId, (int)Flight::get('auth.user')['id_user']);
            $_SESSION['customer_notice'] = $id === null ? 'Client créé.' : 'Client modifié.';
            Flight::redirect('/customers', 303);
        });
    }
    public static function delete($id) {
        self::run(function ($repo) use ($id) {
            if (!OutilsCrud::verifierJetonCsrf('Gestion des clients', 'Formulaire expiré. Rechargez la page.')) return;
            $customer = self::customer($repo, $id);
            if (!$customer) return;
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') { self::error(400, 'Confirmez la suppression du client.'); return; }
            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);
            $repo->delete((int)$customer['id_customer'], (int)Flight::get('auth.user')['id_user'], $comment);
            $_SESSION['customer_notice'] = 'Client supprimé.';
            Flight::redirect('/customers', 303);
        });
    }
}
