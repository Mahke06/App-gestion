<?php
class AuthController {
    private static function service() {
        return new UserService(new UserRepository(Flight::db()));
    }

    private static function validToken() {
        $token = Flight::request()->data->csrf_token;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            Flight::halt(403, 'Formulaire expiré. Rechargez la page.');
            return false;
        }
        return true;
    }

    public static function showRegister() {
        Flight::render('auth/register', ['values' => [], 'errors' => []]);
    }

    public static function postRegister() {
        if (!self::validToken()) return;
        $input = Flight::request()->data->getData();
        $values = [
            'nom_user' => trim((string)($input['nom_user'] ?? '')),
            'email' => strtolower(trim((string)($input['email'] ?? ''))),
        ];
        try {
            $repo = new UserRepository(Flight::db());
            $result = Validator::validateRegister($input, $repo);
            $values = $result['values'];
            $errors = $result['errors'];
            if ($result['ok']) {
                (new UserService($repo))->register($values, (string)$input['password']);
                $_SESSION['registered'] = true;
                Flight::redirect('/login');
                return;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors = ['_global' => $e->getCode() === '23000'
                ? 'Ce nom ou cet email est déjà utilisé.'
                : 'La base de données est indisponible. Réessayez plus tard.'];
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            $errors = ['_global' => 'Impossible de créer le compte. Vérifiez la configuration de la base.'];
        }
        Flight::render('auth/register', ['values' => $values, 'errors' => $errors]);
    }

    public static function showLogin() {
        if (!empty($_SESSION['user'])) {
            Flight::redirect('/');
            return;
        }
        $registered = !empty($_SESSION['registered']);
        unset($_SESSION['registered']);
        Flight::render('auth/login', ['email' => '', 'error' => '', 'registered' => $registered]);
    }

    public static function postLogin() {
        if (!self::validToken()) return;
        $email = strtolower(trim((string)Flight::request()->data->email));
        $password = (string)Flight::request()->data->password;
        $error = 'Email ou mot de passe incorrect.';
        try {
            $user = filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== ''
                ? self::service()->login($email, $password) : false;
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                unset($_SESSION['login_redirect']);
                Flight::redirect('/');
                return;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'La base de données est indisponible. Réessayez plus tard.';
        }
        Flight::render('auth/login', ['email' => $email, 'error' => $error, 'registered' => false]);
    }

    public static function profile() {
        $user = Flight::get('auth.user');
        $id = (int)$user['id_user'];
        try {
            $isStaff = in_array($user['role'], ['Gestionnaire', 'Admin'], true);
            if ($isStaff) {
                $dashboard = new DashboardRepository(Flight::db());
                $summary = [
                    'recentOrders' => $dashboard->recentOrders(null, null, 3),
                    'recentActivity' => $dashboard->recentActivity(null, null, 4),
                ];
            } else {
                $summary = (new OrderRepository(Flight::db()))->resumeAchatsUtilisateur($id);
            }
            Flight::render('profil/profil', array_merge([
                'title' => 'Mon profil',
                'isStaff' => $isStaff,
                'user' => $user,
                'notice' => OutilsCrud::recupererNotification('profile_notice'),
                'profileErrors' => $_SESSION['profile_errors'] ?? [],
                'profileValues' => $_SESSION['profile_values'] ?? ['nom_user' => $user['nom_user'], 'email' => $user['email']],
                'passwordErrors' => $_SESSION['password_errors'] ?? [],
            ], $summary));
            unset($_SESSION['profile_errors'], $_SESSION['password_errors'], $_SESSION['profile_values']);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', [
                'title' => 'Profil indisponible',
                'message' => 'Réessayez dans quelques instants.',
            ]);
        }
    }

    public static function modifierProfil() {
        if (!OutilsCrud::verifierJetonCsrf('Profil indisponible', 'Formulaire expiré. Rechargez la page.')) return;
        $user = Flight::get('auth.user');
        $input = Flight::request()->data->getData();
        $name = OutilsCrud::texte($input['nom_user'] ?? '');
        $email = strtolower(OutilsCrud::texte($input['email'] ?? ''));
        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['nom_user'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        try {
            $repo = new UserRepository(Flight::db());
            if (!isset($errors['nom_user']) && $repo->nomUtilisateurExisteSauf($name, (int)$user['id_user'])) {
                $errors['nom_user'] = 'Ce nom est déjà utilisé.';
            }
            if (!isset($errors['email']) && $repo->emailExisteSauf($email, (int)$user['id_user'])) {
                $errors['email'] = 'Cet e-mail est déjà utilisé.';
            }
            if (!$errors) {
                $repo->updateProfile((int)$user['id_user'], $name, $email);
                $_SESSION['profile_notice'] = 'Informations personnelles enregistrées.';
            } else {
                $_SESSION['profile_values'] = ['nom_user' => $name, 'email' => $email];
                $_SESSION['profile_errors'] = $errors;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['profile_errors'] = ['_global' => 'Le profil n’a pas pu être enregistré.'];
        }
        Flight::redirect('/profil', 303);
    }

    public static function modifierMotDePasse() {
        if (!OutilsCrud::verifierJetonCsrf('Mot de passe indisponible', 'Formulaire expiré. Rechargez la page.')) return;
        $user = Flight::get('auth.user');
        $input = Flight::request()->data->getData();
        $ancienMotDePasse = (string)($input['ancien_mot_de_passe'] ?? '');
        $nouveauMotDePasse = (string)($input['nouveau_mot_de_passe'] ?? '');
        $confirmation = (string)($input['confirmation_mot_de_passe'] ?? '');
        $errors = [];

        if (strlen($nouveauMotDePasse) < 8 || strlen($nouveauMotDePasse) > 72) {
            $errors['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir entre 8 et 72 caractères.';
        } elseif ($nouveauMotDePasse !== $confirmation) {
            $errors['confirmation_mot_de_passe'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
        }

        try {
            $repo = new UserRepository(Flight::db());
            $account = $repo->findPasswordById((int)$user['id_user']);
            if (!$account || !password_verify($ancienMotDePasse, $account['mdp'])) {
                $errors['ancien_mot_de_passe'] = 'Mot de passe actuel incorrect.';
            }
            if (!$errors) {
                $repo->updatePassword((int)$user['id_user'], password_hash($nouveauMotDePasse, PASSWORD_DEFAULT));
                $_SESSION['profile_notice'] = 'Mot de passe modifié.';
            } else {
                $_SESSION['password_errors'] = $errors;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['password_errors'] = ['_global' => 'Le mot de passe n’a pas pu être modifié.'];
        }
        Flight::redirect('/profil', 303);
    }

    public static function bibliotheque() {
        $user = Flight::get('auth.user');
        $id = (int)$user['id_user'];
        try {
            $page = filter_var(Flight::request()->query->page ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
            $data = (new OrderRepository(Flight::db()))->bibliothequeUtilisateur($id, $page);
            Flight::render('profil/bibliotheque', array_merge($data, ['title' => 'Ma bibliothèque']));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', ['title' => 'Bibliothèque indisponible', 'message' => 'Réessayez dans quelques instants.']);
        }
    }

    public static function logout() {
        if (!self::validToken()) return;
        if ((Flight::request()->data->confirm ?? null) !== '1') {
            OutilsCrud::afficherErreur(422, 'Déconnexion', 'Confirmez la déconnexion depuis votre profil.');
            return;
        }
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        Flight::redirect('/login');
    }
}
