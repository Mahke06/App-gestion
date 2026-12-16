<?php
class AdminUserController {
    private static function run(callable $action): void {
        try { $action(new UserModel(Flight::db()));
        } catch (DomainException $e) {
            Helper::error(409, 'Action impossible', $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Comptes indisponibles', 'Action non enregistrée. Réessayez.');
        }
    }

    public static function index(): void {
        self::run(function ($repo) {
            $input = Flight::request()->query->getData();
            $search = Helper::text($input['q'] ?? '');
            $roles = $repo->roles();
            $roleId = Helper::id($input['role'] ?? null);
            if (!in_array($roleId, array_map('intval', array_column($roles, 'id_role')), true)) $roleId = null;
            $result = $repo->listingAdmin($search, $roleId, Helper::id($input['page'] ?? 1) ?: 1);
            Flight::render('admin/users', array_merge($result, [
                'title' => 'Gestion des comptes', 'search' => $search, 'roleId' => $roleId, 'roles' => $roles,
                'notice' => Helper::flash('account_notice'),
                'actorId' => (int)Flight::get('auth.user')['id_user'],
            ]));
        });
    }

    private static function renderForm($repo, array $account, array $errors = [], int $status = 200): void {
        Flight::response()->status($status);
        Flight::render('admin/user-form', [
            'title' => isset($account['id_user']) ? 'Modifier le compte' : 'Ajouter un compte',
            'account' => $account, 'roles' => $repo->roles(), 'errors' => $errors,
            'actorId' => (int)Flight::get('auth.user')['id_user'],
        ]);
    }

    public static function form($id = null): void {
        self::run(function ($repo) use ($id) {
            $account = ['nom_user' => '', 'email' => '', 'id_role' => ''];
            if ($id !== null) {
                $id = Helper::id($id);
                $account = $id ? $repo->findById($id) : false;
                if (!$account) { Helper::error(404, 'Compte introuvable', 'Ce compte n’existe pas.'); return; }
            }
            self::renderForm($repo, $account);
        });
    }

    public static function save($id = null): void {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) return;
            $editing = $id !== null;
            $id = $editing ? Helper::id($id) : null;
            if ($editing && (!$id || !$repo->findById($id))) { Helper::error(404, 'Compte introuvable', 'Ce compte n’existe pas.'); return; }
            $input = Flight::request()->data->getData();
            $name = Helper::text($input['nom_user'] ?? '');
            $email = strtolower(Helper::text($input['email'] ?? ''));
            $roleId = Helper::id($input['id_role'] ?? null);
            $password = is_string($input['password'] ?? null) ? $input['password'] : '';
            $errors = [];
            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors['nom_user'] = 'Le nom doit contenir entre 2 et 100 caractères.';
            elseif ($repo->nomUtilisateurExisteSauf($name, $id ?? 0)) $errors['nom_user'] = 'Ce nom est déjà utilisé.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) $errors['email'] = 'Saisissez une adresse e-mail valide.';
            elseif ($repo->emailExisteSauf($email, $id ?? 0)) $errors['email'] = 'Cet e-mail est déjà utilisé.';
            if (!$roleId || !in_array($roleId, array_map('intval', array_column($repo->roles(), 'id_role')), true)) $errors['id_role'] = 'Choisissez un rôle de la liste.';
            if (!$editing && (strlen($password) < 8 || strlen($password) > 72)) $errors['password'] = 'Le mot de passe doit contenir entre 8 et 72 octets.';
            $account = ['nom_user' => $name, 'email' => $email, 'id_role' => $roleId ?: ''];
            if ($editing) $account['id_user'] = $id;
            if ($errors) { self::renderForm($repo, $account, $errors, 422); return; }
            $repo->saveByAdmin($id, $name, $email, $roleId, $editing ? null : $password, (int)Flight::get('auth.user')['id_user']);
            $_SESSION['account_notice'] = $editing ? 'Compte modifié.' : 'Compte ajouté.';
            Flight::redirect('/gestion/comptes', 303);
        });
    }

    public static function delete($id): void {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) return;
            $id = Helper::id($id);
            if (!$id || !$repo->findById($id)) { Helper::error(404, 'Compte introuvable', 'Ce compte n’existe pas.'); return; }
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') { Helper::error(422, 'Suppression refusée', 'Confirmez la suppression du compte.'); return; }
            $repo->deleteByAdmin($id, (int)Flight::get('auth.user')['id_user'], AuditLog::validerCommentaire($input['commentaire'] ?? null));
            $_SESSION['account_notice'] = 'Compte supprimé.';
            Flight::redirect('/gestion/comptes', 303);
        });
    }
}
