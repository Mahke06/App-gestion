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
        Flight::response()->header('Cache-Control', 'no-store');
        if (!empty($_SESSION['user'])) { Flight::redirect('/'); return; }
        $link = $_SESSION['registration_link'] ?? null;
        if ($link && $link['expires_at'] <= time()) {
            unset($_SESSION['registration_link']);
            $link = null;
        }
        $pending = $_SESSION['pending_registration'] ?? null;
        if ($pending && $pending['expires_at'] <= time()) {
            unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
            $pending = $link = null;
        }
        Flight::render('auth/register', ['values' => $pending['values'] ?? [], 'errors' => [], 'confirmationLink' => $link]);
    }

    public static function postRegister() {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!empty($_SESSION['user'])) { Flight::redirect('/'); return; }
        if (!self::validToken()) return;
        $input = Flight::request()->data->getData();
        $values = [
            'nom_user' => OutilsCrud::texte($input['nom_user'] ?? ''),
            'email' => strtolower(OutilsCrud::texte($input['email'] ?? '')),
        ];
        try {
            $repo = new UserRepository(Flight::db());
            $result = Validator::validateRegister($input, $repo);
            $values = $result['values'];
            $errors = $result['errors'];
            if ($result['ok']) {
                RegistrationConfirmation::prepare($values, $input['password']);
                Flight::redirect('/register', 303);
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

    public static function showRegistrationConfirmation() {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::response()->header('Referrer-Policy', 'no-referrer');
        $token = Flight::request()->query->token;
        $valid = RegistrationConfirmation::find($token) !== null;
        Flight::response()->status($valid ? 200 : 410);
        Flight::render('auth/register-confirmation', [
            'title' => 'Confirmer l’inscription', 'valid' => $valid, 'token' => $valid ? $token : '',
            'error' => $valid ? '' : 'Ce lien est invalide ou expiré. Recommencez l’inscription.',
        ]);
    }

    public static function confirmRegistration() {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::response()->header('Referrer-Policy', 'no-referrer');
        if (!self::validToken()) return;
        $token = Flight::request()->data->token;
        $valid = RegistrationConfirmation::find($token) !== null;
        if (!$valid) {
            Flight::response()->status(410);
            $error = 'Ce lien est invalide ou expiré. Recommencez l’inscription.';
        } else {
            try {
                RegistrationConfirmation::confirm(new UserRepository(Flight::db()), $token);
                $_SESSION['registered'] = true;
                Flight::redirect('/login', 303);
                return;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                if ($e->getCode() === '23000') {
                    unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
                    $valid = false;
                    $error = 'Ce nom ou cet e-mail est déjà utilisé. Recommencez l’inscription.';
                    Flight::response()->status(409);
                } else {
                    $error = 'Création indisponible. Réessayez.';
                    Flight::response()->status(503);
                }
            } catch (RuntimeException $e) {
                error_log($e->getMessage());
                $error = 'Création indisponible. Réessayez.';
                Flight::response()->status(503);
            }
        }
        Flight::render('auth/register-confirmation', [
            'title' => 'Confirmer l’inscription', 'valid' => $valid, 'token' => $valid ? $token : '', 'error' => $error,
        ]);
    }

    public static function showLogin() {
        if (!empty($_SESSION['user'])) {
            Flight::redirect('/');
            return;
        }
        $registered = !empty($_SESSION['registered']);
        $resetSuccess = !empty($_SESSION['reset_success']);
        unset($_SESSION['registered']);
        unset($_SESSION['reset_success']);
        Flight::render('auth/login', [
            'email' => '',
            'error' => '',
            'registered' => $registered,
            'resetSuccess' => $resetSuccess,
        ]);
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
        Flight::render('auth/login', [
            'email' => $email,
            'error' => $error,
            'registered' => false,
            'resetSuccess' => false,
        ]);
    }

    public static function showForgot() {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::render('auth/forgot-password', [
            'sent' => false,
            'email' => '',
            'error' => '',
            'resetLink' => null,
        ]);
    }

    private static function afficherLienReinitialisationEnLocal(): bool {
        $host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        $host = is_string($host) ? trim(strtolower($host), '[]') : '';
        $remote = strtolower($_SERVER['REMOTE_ADDR'] ?? '');
        if (str_starts_with($remote, '::ffff:')) $remote = substr($remote, 7);

        $localHost = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
        $localAddress = $remote === '::1'
            || (filter_var($remote, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && str_starts_with($remote, '127.'));
        return $localHost && $localAddress;
    }

    public static function postForgot() {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!OutilsCrud::verifierJetonCsrf('Mot de passe oublié', 'Formulaire expiré. Rechargez la page.')) return;

        $input = Flight::request()->data->getData();
        $email = strtolower(OutilsCrud::texte($input['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            Flight::render('auth/forgot-password', [
                'sent' => false,
                'email' => $email,
                'error' => 'Saisissez une adresse e-mail valide.',
                'resetLink' => null,
            ]);
            return;
        }

        try {
            $resetLink = (new PasswordResetService(Flight::db()))->demanderReinitialisation($email);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Réinitialisation indisponible', 'Réessayez dans quelques instants.');
            return;
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Réinitialisation indisponible', 'Réessayez dans quelques instants.');
            return;
        }

        Flight::render('auth/forgot-password', [
            'sent' => true,
            'email' => '',
            'error' => '',
            'resetLink' => self::afficherLienReinitialisationEnLocal() ? $resetLink : null,
        ]);
    }

    private static function resetPage(bool $valid, string $token = '', array $errors = [], string $error = '') {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::response()->header('Referrer-Policy', 'no-referrer');
        Flight::response()->header('X-Robots-Tag', 'noindex');
        Flight::render('auth/reset-password', compact('valid', 'token', 'errors', 'error'));
    }

    private static function resetFormGrantIsValid(string $token): bool {
        $grant = $_SESSION['password_reset_form'] ?? null;
        return is_array($grant)
            && isset($grant['token_hash'], $grant['expires_at'])
            && is_string($grant['token_hash'])
            && is_int($grant['expires_at'])
            && $grant['expires_at'] > time()
            && hash_equals($grant['token_hash'], hash('sha256', $token));
    }

    public static function showReset() {
        $tokenValue = Flight::request()->query->token ?? '';
        $token = is_string($tokenValue) ? $tokenValue : '';
        try {
            $valid = $token !== '' && (new PasswordResetService(Flight::db()))->jetonValide($token);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Réinitialisation indisponible', 'Réessayez dans quelques instants.');
            return;
        }
        if ($valid) {
            $_SESSION['password_reset_form'] = [
                'token_hash' => hash('sha256', $token),
                'expires_at' => time() + PasswordResetService::DUREE_FORMULAIRE,
            ];
        }
        self::resetPage(
            $valid,
            $valid ? $token : '',
            [],
            $valid ? '' : 'Ce lien de réinitialisation est invalide ou expiré.'
        );
    }

    public static function postReset() {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::response()->header('Referrer-Policy', 'no-referrer');
        Flight::response()->header('X-Robots-Tag', 'noindex');
        if (!OutilsCrud::verifierJetonCsrf('Réinitialisation du mot de passe', 'Formulaire expiré. Rechargez la page.')) return;

        $input = Flight::request()->data->getData();
        $token = is_string($input['token'] ?? null) ? $input['token'] : '';
        $password = is_string($input['password'] ?? null) ? $input['password'] : '';
        $confirmation = is_string($input['confirmation'] ?? null) ? $input['confirmation'] : '';
        $errors = [];

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Le mot de passe doit contenir entre 8 et 72 octets.';
        } elseif ($password !== $confirmation) {
            $errors['confirmation'] = 'La confirmation ne correspond pas au mot de passe.';
        }

        try {
            $service = new PasswordResetService(Flight::db());
            $formGrantValid = self::resetFormGrantIsValid($token);
            if (!$service->jetonValide($token) && !$formGrantValid) {
                Flight::response()->status(410);
                self::resetPage(false, '', [], 'Ce lien de réinitialisation est invalide ou expiré.');
                return;
            }
            if ($errors) {
                self::resetPage(true, $token, $errors);
                return;
            }
            $service->reinitialiserMotDePasse($token, $password, $formGrantValid);
        } catch (DomainException $e) {
            Flight::response()->status(410);
            self::resetPage(false, '', [], 'Ce lien de réinitialisation est invalide ou expiré.');
            return;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Réinitialisation indisponible', 'Réessayez dans quelques instants.');
            return;
        }

        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['reset_success'] = true;
        Flight::redirect('/login', 303);
    }

    public static function profile() {
        $user = Flight::get('auth.user');
        $id = (int)$user['id_user'];
        try {
            $preferences = (new UserPreferenceRepository(Flight::db()))->trouverPourUtilisateur($id);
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
                'preferences' => array_merge($preferences, $_SESSION['preferences_values'] ?? []),
                'preferencesErrors' => $_SESSION['preferences_errors'] ?? [],
            ], $summary));
            unset(
                $_SESSION['profile_errors'],
                $_SESSION['password_errors'],
                $_SESSION['profile_values'],
                $_SESSION['preferences_values'],
                $_SESSION['preferences_errors']
            );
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

    public static function modifierPreferences() {
        if (!OutilsCrud::verifierJetonCsrf('Préférences indisponibles', 'Formulaire expiré. Rechargez la page.')) return;

        $user = Flight::get('auth.user');
        $input = Flight::request()->data->getData();
        $language = is_string($input['language'] ?? null) ? $input['language'] : '';
        $notificationsValue = $input['notifications_enabled'] ?? null;
        $validNotificationValues = ['0', '1', 0, 1];
        $errors = [];

        if (!in_array($language, UserPreferenceRepository::LANGUES, true)) {
            $errors['language'] = 'Choisissez une langue disponible.';
        }
        if (!in_array($notificationsValue, $validNotificationValues, true)) {
            $errors['notifications_enabled'] = 'Choisissez une option de notification valide.';
        }

        if ($errors) {
            $_SESSION['preferences_values'] = [
                'language' => in_array($language, UserPreferenceRepository::LANGUES, true) ? $language : 'fr',
                'notifications_enabled' => in_array($notificationsValue, $validNotificationValues, true)
                    ? (int)$notificationsValue
                    : 1,
            ];
            $_SESSION['preferences_errors'] = $errors;
            Flight::redirect('/profil', 303);
            return;
        }

        try {
            (new UserPreferenceRepository(Flight::db()))->enregistrer(
                (int)$user['id_user'],
                $language,
                (string)$notificationsValue === '1'
            );
            $_SESSION['profile_notice'] = 'Préférences enregistrées.';
        } catch (DomainException $e) {
            $_SESSION['preferences_errors'] = ['_global' => $e->getMessage()];
            $_SESSION['preferences_values'] = [
                'language' => $language,
                'notifications_enabled' => (int)$notificationsValue,
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['preferences_errors'] = ['_global' => 'Les préférences n’ont pas pu être enregistrées.'];
            $_SESSION['preferences_values'] = [
                'language' => $language,
                'notifications_enabled' => (int)$notificationsValue,
            ];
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
