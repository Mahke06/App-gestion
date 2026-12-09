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
        $id = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            Flight::redirect('/login');
            return;
        }

        try {
            $user = (new UserRepository(Flight::db()))->findById($id);
            if (!$user) {
                unset($_SESSION['user']);
                Flight::redirect('/login');
                return;
            }

            $_SESSION['user'] = $user;
            $summary = (new OrderRepository(Flight::db()))->resumeAchatsUtilisateur($id);
            Flight::render('profil/profil', array_merge([
                'title' => 'Mon profil',
                'user' => $user,
            ], $summary));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', [
                'title' => 'Profil indisponible',
                'message' => 'Réessayez dans quelques instants.',
            ]);
        }
    }

    public static function library() {
        $id = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) { Flight::redirect('/login'); return; }
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $user = (new UserRepository(Flight::db()))->findById($id);
            if (!$user) { unset($_SESSION['user']); Flight::redirect('/login'); return; }
            $_SESSION['user'] = $user;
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
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        Flight::redirect('/login');
    }
}
