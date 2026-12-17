<?php

class AdminUserController
{
    private static function run(callable $action): void
    {
        try {
            $action(new UserModel(Flight::db()));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Comptes indisponibles', 'Action non enregistrée. Réessayez.');
        } catch (Exception $e) {
            Helper::error(409, 'Action impossible', $e->getMessage());
        }
    }

    public static function index(): void
    {
        self::run(function ($repo) {
            $input = Flight::request()->query->getData();
            $search = Helper::text($input['q'] ?? '');
            $roles = $repo->roles();

            $roleId = Helper::id($input['role'] ?? null);
            $roleIds = array_map('intval', array_column($roles, 'id_role'));

            if (!in_array($roleId, $roleIds, true)) {
                $roleId = null;
            }

            $page = Helper::id($input['page'] ?? 1);
            if (!$page) {
                $page = 1;
            }

            $result = $repo->listingAdmin($search, $roleId, $page);

            Flight::render('admin/users', array_merge($result, [
                'title' => 'Gestion des comptes',
                'search' => $search,
                'roleId' => $roleId,
                'roles' => $roles,
                'notice' => Helper::flash('account_notice'),
                'actorId' => (int) Flight::get('auth.user')['id_user'],
            ]));
        });
    }

    private static function renderForm($repo, array $account, array $errors = [], int $status = 200): void
    {
        Flight::response()->status($status);

        $title = 'Ajouter un compte';
        if (isset($account['id_user'])) {
            $title = 'Modifier le compte';
        }

        Flight::render('admin/user-form', [
            'title' => $title,
            'account' => $account,
            'roles' => $repo->roles(),
            'errors' => $errors,
            'actorId' => (int) Flight::get('auth.user')['id_user'],
        ]);
    }

    public static function form($id = null): void
    {
        self::run(function ($repo) use ($id) {
            $account = [
                'nom_user' => '',
                'email' => '',
                'id_role' => '',
            ];

            if ($id !== null) {
                $id = Helper::id($id);
                $account = false;

                if ($id) {
                    $account = $repo->findById($id);
                }

                if (!$account) {
                    Helper::error(404, 'Compte introuvable', 'Ce compte n’existe pas.');
                    return;
                }
            }

            self::renderForm($repo, $account);
        });
    }

    public static function save($id = null): void
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $editing = $id !== null;
            if ($editing) {
                $id = Helper::id($id);
            } else {
                $id = null;
            }

            if ($editing && (!$id || !$repo->findById($id))) {
                Helper::error(404, 'Compte introuvable', 'Ce compte n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();
            $name = Helper::text($input['nom_user'] ?? '');
            $email = strtolower(Helper::text($input['email'] ?? ''));
            $roleId = Helper::id($input['id_role'] ?? null);
            $password = '';
            if (is_string($input['password'] ?? null)) {
                $password = $input['password'];
            }

            $errors = [];

            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
                $errors['nom_user'] = 'Le nom doit contenir entre 2 et 100 caractères.';
            } elseif ($repo->nomUtilisateurExisteSauf($name, $id ?? 0)) {
                $errors['nom_user'] = 'Ce nom est déjà utilisé.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
                $errors['email'] = 'Saisissez une adresse e-mail valide.';
            } elseif ($repo->emailExisteSauf($email, $id ?? 0)) {
                $errors['email'] = 'Cet e-mail est déjà utilisé.';
            }

            $roleIds = array_map('intval', array_column($repo->roles(), 'id_role'));
            if (!$roleId || !in_array($roleId, $roleIds, true)) {
                $errors['id_role'] = 'Choisissez un rôle de la liste.';
            }

            if (!$editing && (strlen($password) < 8 || strlen($password) > 72)) {
                $errors['password'] = 'Le mot de passe doit contenir entre 8 et 72 octets.';
            }

            $accountRoleId = '';
            if ($roleId) {
                $accountRoleId = $roleId;
            }

            $account = [
                'nom_user' => $name,
                'email' => $email,
                'id_role' => $accountRoleId,
            ];

            if ($editing) {
                $account['id_user'] = $id;
            }

            if ($errors) {
                self::renderForm($repo, $account, $errors, 422);
                return;
            }

            $passwordToSave = $password;
            if ($editing) {
                $passwordToSave = null;
            }

            $repo->saveByAdmin(
                $id,
                $name,
                $email,
                $roleId,
                $passwordToSave,
                (int) Flight::get('auth.user')['id_user']
            );

            if ($editing) {
                $_SESSION['account_notice'] = 'Compte modifié.';
            } else {
                $_SESSION['account_notice'] = 'Compte ajouté.';
            }
            Flight::redirect('/gestion/comptes', 303);
        });
    }

    public static function delete($id): void
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $id = Helper::id($id);

            if (!$id || !$repo->findById($id)) {
                Helper::error(404, 'Compte introuvable', 'Ce compte n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();

            if (($input['confirm'] ?? null) !== '1') {
                Helper::error(422, 'Suppression refusée', 'Confirmez la suppression du compte.');
                return;
            }

            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);

            $repo->deleteByAdmin(
                $id,
                (int) Flight::get('auth.user')['id_user'],
                $comment
            );

            $_SESSION['account_notice'] = 'Compte supprimé.';
            Flight::redirect('/gestion/comptes', 303);
        });
    }
}
