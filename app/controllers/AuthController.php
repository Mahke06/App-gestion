<?php

class AuthController
{
    private static function model()
    {
        return new UserModel(Flight::db());
    }

    private static function csrfOk()
    {
        $token = Flight::request()->data->csrf_token;

        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            Flight::halt(403, 'Formulaire expiré. Rechargez la page.');
            return false;
        }

        return true;
    }

    public static function showRegister()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        if (!empty($_SESSION['user'])) {
            Flight::redirect('/');
            return;
        }

        $link = $_SESSION['registration_link'] ?? null;
        if ($link && $link['expires_at'] <= time()) {
            unset($_SESSION['registration_link']);
            $link = null;
        }

        $pending = $_SESSION['pending_registration'] ?? null;
        if ($pending && $pending['expires_at'] <= time()) {
            unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
            $pending = null;
            $link = null;
        }

        Flight::render('auth/register', [
            'values' => $pending['values'] ?? [],
            'errors' => [],
            'confirmationLink' => $link,
        ]);
    }

    public static function postRegister()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        if (!empty($_SESSION['user'])) {
            Flight::redirect('/');
            return;
        }

        if (!self::csrfOk()) {
            return;
        }

        $input = Flight::request()->data->getData();
        $values = [
            'nom_user' => Helper::text($input['nom_user'] ?? ''),
            'email' => strtolower(Helper::text($input['email'] ?? '')),
        ];
        $errors = [];

        try {
            $repo = self::model();
            $result = UserModel::validateRegister($input, $repo);

            $values = $result['values'];
            $errors = $result['errors'];

            if ($result['ok']) {
                $token = bin2hex(random_bytes(32));

                $_SESSION['pending_registration'] = [
                    'values' => $values,
                    'password_hash' => password_hash((string) $input['password'], PASSWORD_DEFAULT),
                    'token_hash' => hash('sha256', $token),
                    'expires_at' => time() + 600,
                ];

                $_SESSION['registration_link'] = [
                    'url' => '/register/confirmation?token=' . $token,
                    'expires_at' => time() + 30,
                ];

                Flight::redirect('/register', 303);
                return;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());

            $errors = [
                '_global' => $e->getCode() === '23000'
                    ? 'Ce nom ou cet email est déjà utilisé.'
                    : 'La base de données est indisponible. Réessayez plus tard.',
            ];
        } catch (Exception $e) {
            error_log($e->getMessage());
            $errors = ['_global' => 'Impossible de créer le compte.'];
        }

        Flight::render('auth/register', [
            'values' => $values,
            'errors' => $errors,
        ]);
    }

    private static function pendingRegistration($token)
    {
        $pending = $_SESSION['pending_registration'] ?? null;

        if ($pending && $pending['expires_at'] <= time()) {
            unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
            return null;
        }

        if (!$pending) {
            return null;
        }

        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return null;
        }

        if (!hash_equals($pending['token_hash'], hash('sha256', $token))) {
            return null;
        }

        return $pending;
    }

    public static function showRegistrationConfirmation()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        $token = Flight::request()->query->token;
        $valid = self::pendingRegistration($token) !== null;

        $status = 410;
        $tokenValue = '';
        $error = 'Ce lien est invalide ou expiré. Recommencez l’inscription.';

        if ($valid) {
            $status = 200;
            $tokenValue = $token;
            $error = '';
        }

        Flight::response()->status($status);
        Flight::render('auth/register-confirmation', [
            'title' => 'Confirmer l’inscription',
            'valid' => $valid,
            'token' => $tokenValue,
            'error' => $error,
        ]);
    }

    public static function confirmRegistration()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        if (!self::csrfOk()) {
            return;
        }

        $token = Flight::request()->data->token;
        $pending = self::pendingRegistration($token);

        if (!$pending) {
            Flight::response()->status(410);
            Flight::render('auth/register-confirmation', [
                'title' => 'Confirmer l’inscription',
                'valid' => false,
                'token' => '',
                'error' => 'Ce lien est invalide ou expiré. Recommencez l’inscription.',
            ]);
            return;
        }

        try {
            self::model()->create(
                $pending['values']['nom_user'],
                $pending['values']['email'],
                $pending['password_hash']
            );

            unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
            $_SESSION['registered'] = true;

            Flight::redirect('/login', 303);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            unset($_SESSION['pending_registration'], $_SESSION['registration_link']);

            Flight::response()->status(409);
            Flight::render('auth/register-confirmation', [
                'title' => 'Confirmer l’inscription',
                'valid' => false,
                'token' => '',
                'error' => 'Ce nom ou cet e-mail est déjà utilisé. Recommencez l’inscription.',
            ]);
        }
    }

    public static function showLogin()
    {
        if (!empty($_SESSION['user'])) {
            Flight::redirect('/');
            return;
        }

        $registered = !empty($_SESSION['registered']);
        $resetSuccess = !empty($_SESSION['reset_success']);

        unset($_SESSION['registered'], $_SESSION['reset_success']);

        Flight::render('auth/login', [
            'email' => '',
            'error' => '',
            'registered' => $registered,
            'resetSuccess' => $resetSuccess,
        ]);
    }

    public static function postLogin()
    {
        if (!self::csrfOk()) {
            return;
        }

        $email = strtolower(trim((string) Flight::request()->data->email));
        $password = (string) Flight::request()->data->password;
        $error = 'Email ou mot de passe incorrect.';

        try {
            $validInput = filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '';
            $user = $validInput ? self::model()->login($email, $password) : false;

            if (!$user && $validInput) {
                self::journaliserConnexionEchouee($email);
            }

            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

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

    private static function journaliserConnexionEchouee(string $email): void
    {
        try {
            $account = self::model()->findByEmail($email);

            if ($account) {
                (new AuditLogModel(Flight::db()))->enregistrer(
                    AuditLog::connexionEchouee((int) $account['id_user'])
                );
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }

    public static function showForgot()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        Flight::render('auth/forgot-password', [
            'sent' => false,
            'email' => '',
            'error' => '',
            'resetLink' => null,
        ]);
    }

    public static function postForgot()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        if (!Helper::csrfOk('Mot de passe oublié', 'Formulaire expiré. Rechargez la page.')) {
            return;
        }

        $email = strtolower(Helper::text(Flight::request()->data->email ?? ''));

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
            $resetLink = (new PasswordResetModel(Flight::db()))->demanderReinitialisation($email);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Réinitialisation indisponible', 'Réessayez dans quelques instants.');
            return;
        }

        $host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        if (is_string($host)) {
            $host = trim(strtolower($host), '[]');
        } else {
            $host = '';
        }

        $local = in_array($host, ['localhost', '127.0.0.1', '::1'], true);

        $resetLinkValue = null;
        if ($local) {
            $resetLinkValue = $resetLink;
        }

        Flight::render('auth/forgot-password', [
            'sent' => true,
            'email' => '',
            'error' => '',
            'resetLink' => $resetLinkValue,
        ]);
    }

    private static function resetPage(bool $valid, string $token = '', array $errors = [], string $error = '')
    {
        Flight::response()->header('Cache-Control', 'no-store');

        Flight::render('auth/reset-password', [
            'valid' => $valid,
            'token' => $token,
            'errors' => $errors,
            'error' => $error,
        ]);
    }

    public static function showReset()
    {
        $token = '';
        $queryToken = Flight::request()->query->token ?? '';
        if (is_string($queryToken)) {
            $token = $queryToken;
        }

        try {
            $valid = $token !== '' && (new PasswordResetModel(Flight::db()))->jetonValide($token);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Réinitialisation indisponible', 'Réessayez dans quelques instants.');
            return;
        }

        if ($valid) {
            $_SESSION['password_reset_form'] = [
                'token_hash' => hash('sha256', $token),
                'expires_at' => time() + PasswordResetModel::DUREE_FORMULAIRE,
            ];
        }

        $tokenValue = '';
        $errorValue = '';
        if ($valid) {
            $tokenValue = $token;
        } else {
            $errorValue = 'Ce lien de réinitialisation est invalide ou expiré.';
        }

        self::resetPage(
            $valid,
            $tokenValue,
            [],
            $errorValue
        );
    }

    public static function postReset()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        if (!Helper::csrfOk('Réinitialisation du mot de passe', 'Formulaire expiré. Rechargez la page.')) {
            return;
        }

        $input = Flight::request()->data->getData();
        $token = '';
        if (is_string($input['token'] ?? null)) {
            $token = $input['token'];
        }

        $password = '';
        if (is_string($input['password'] ?? null)) {
            $password = $input['password'];
        }

        $confirm = '';
        if (is_string($input['password_confirm'] ?? null)) {
            $confirm = $input['password_confirm'];
        }

        $grant = $_SESSION['password_reset_form'] ?? null;
        $grantOk = is_array($grant)
            && ($grant['expires_at'] ?? 0) > time()
            && hash_equals((string) ($grant['token_hash'] ?? ''), hash('sha256', $token));

        $errors = [];

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Le mot de passe doit contenir entre 8 et 72 octets.';
        }

        if ($password !== $confirm) {
            $errors['password_confirm'] = 'La confirmation ne correspond pas au mot de passe.';
        }

        if (!$grantOk) {
            self::resetPage(false, '', [], 'Ce lien de réinitialisation est invalide ou expiré.');
            return;
        }

        if ($errors) {
            self::resetPage(true, $token, $errors, '');
            return;
        }

        try {
            $model = new PasswordResetModel(Flight::db());
            $model->reinitialiser($token, password_hash($password, PASSWORD_DEFAULT), true);

            unset($_SESSION['password_reset_form']);
            $_SESSION['reset_success'] = true;

            Flight::redirect('/login', 303);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::resetPage(true, $token, [], 'Réinitialisation indisponible. Réessayez.');
        } catch (Exception $e) {
            unset($_SESSION['password_reset_form']);
            self::resetPage(false, '', [], $e->getMessage());
        }
    }

    public static function logout()
    {
        if (!self::csrfOk()) {
            return;
        }

        session_destroy();
        Flight::redirect('/', 303);
    }

    public static function profile()
    {
        try {
            $user = Flight::get('auth.user');
            $orders = new OrderModel(Flight::db());
            $prefs = (new UserPreferenceModel(Flight::db()))->trouverPourUtilisateur((int) $user['id_user']);
            $resume = $orders->resumeAchatsUtilisateur((int) $user['id_user']);

            $isStaff = in_array($user['role'], ['Gestionnaire', 'Admin'], true);
            $recentOrders = [];
            $recentActivity = [];

            if ($isStaff) {
                $db = Flight::db();

                $recentOrders = $db->query("SELECT o.id_order,o.created_at AS date_creation,c.nom_customer,s.libelle AS statut,
                    CASE WHEN s.libelle='Annulée' THEN 0 ELSE COALESCE((SELECT SUM(ol.qte*ol.prix_unitaire) FROM orderline ol WHERE ol.id_order=o.id_order),0) END AS total
                    FROM orders o JOIN customer c ON c.id_customer=o.id_customer
                    JOIN statut_commande s ON s.id_statut=o.id_statut
                    ORDER BY o.created_at DESC, o.id_order DESC LIMIT 5")->fetchAll();

                $recentActivity = $db->query("SELECT a.date_creation,a.activite,a.commentaire,u.nom_user
                    FROM auditlog a JOIN user u ON u.id_user=a.id_user
                    ORDER BY a.date_creation DESC, a.id_auditlog DESC LIMIT 5")->fetchAll();
            }

            Flight::render('profil/profil', [
                'title' => 'Mon profil',
                'user' => $user,
                'isStaff' => $isStaff,
                'nombre_jeux_achetes' => (int) ($resume['nombre_jeux_achetes'] ?? 0),
                'jeux_recents' => $resume['jeux_recents'] ?? [],
                'achats_recents' => $resume['achats_recents'] ?? [],
                'recentOrders' => $recentOrders,
                'recentActivity' => $recentActivity,
                'preferences' => $prefs,
                'notice' => Helper::flash('profile_notice'),
                'error' => Helper::flash('profile_error'),
                'profileErrors' => $_SESSION['profile_errors'] ?? [],
                'passwordErrors' => $_SESSION['password_errors'] ?? [],
                'preferencesErrors' => $_SESSION['preferences_errors'] ?? [],
                'profileValues' => $_SESSION['profile_values'] ?? [
                    'nom_user' => $user['nom_user'],
                    'email' => $user['email'],
                ],
            ]);

            unset($_SESSION['profile_errors'], $_SESSION['password_errors'], $_SESSION['preferences_errors'], $_SESSION['profile_values']);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            Helper::error(500, 'Profil indisponible', 'Une erreur est survenue. Réessayez.');
        }
    }

    public static function modifierProfil()
    {
        if (!Helper::csrfOk('Profil', 'Formulaire expiré. Rechargez la page.')) {
            return;
        }

        $user = Flight::get('auth.user');
        $repo = self::model();
        $input = Flight::request()->data->getData();

        $name = Helper::text($input['nom_user'] ?? '');
        $email = strtolower(Helper::text($input['email'] ?? ''));

        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['nom_user'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }

        if (!$errors && $repo->nomUtilisateurExisteSauf($name, (int) $user['id_user'])) {
            $errors['nom_user'] = 'Ce nom est déjà utilisé.';
        }

        if (!$errors && $repo->emailExisteSauf($email, (int) $user['id_user'])) {
            $errors['email'] = 'Cet e-mail est déjà utilisé.';
        }

        if ($errors) {
            $_SESSION['profile_errors'] = $errors;
            $_SESSION['profile_values'] = [
                'nom_user' => $name,
                'email' => $email,
            ];
        } else {
            try {
                $repo->updateProfile((int) $user['id_user'], $name, $email);
                $_SESSION['profile_notice'] = 'Profil mis à jour.';
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['profile_errors'] = ['_global' => 'Mise à jour impossible.'];
                $_SESSION['profile_values'] = [
                    'nom_user' => $name,
                    'email' => $email,
                ];
            }
        }

        Flight::redirect('/profil', 303);
    }

    public static function modifierMotDePasse()
    {
        if (!Helper::csrfOk('Profil', 'Formulaire expiré. Rechargez la page.')) {
            return;
        }

        $user = Flight::get('auth.user');
        $repo = self::model();
        $input = Flight::request()->data->getData();

        $current = (string) ($input['ancien_mot_de_passe'] ?? $input['current_password'] ?? '');
        $password = (string) ($input['nouveau_mot_de_passe'] ?? $input['password'] ?? '');
        $confirm = (string) ($input['confirmation_mot_de_passe'] ?? $input['password_confirm'] ?? '');

        $account = $repo->findPasswordById((int) $user['id_user']);
        $errors = [];

        if (!$account || !password_verify($current, $account['mdp'])) {
            $errors['ancien_mot_de_passe'] = 'Mot de passe actuel incorrect.';
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir entre 8 et 72 octets.';
        }

        if ($password !== $confirm) {
            $errors['confirmation_mot_de_passe'] = 'La confirmation ne correspond pas.';
        }

        if ($errors) {
            $_SESSION['password_errors'] = $errors;
        } else {
            $repo->updatePassword((int) $user['id_user'], password_hash($password, PASSWORD_DEFAULT));
            $_SESSION['profile_notice'] = 'Mot de passe modifié.';
        }

        Flight::redirect('/profil', 303);
    }

    public static function modifierPreferences()
    {
        if (!Helper::csrfOk('Profil', 'Formulaire expiré. Rechargez la page.')) {
            return;
        }

        $user = Flight::get('auth.user');
        $input = Flight::request()->data->getData();

        $lang = 'fr';
        if (is_string($input['language'] ?? null)) {
            $lang = $input['language'];
        }

        $notifValue = $input['notifications_enabled'] ?? '0';
        $notif = false;

        if (is_array($notifValue)) {
            $notif = in_array('1', $notifValue, true);
        } else {
            if ($notifValue === '1' || $notifValue === 1 || $notifValue === true) {
                $notif = true;
            }
        }

        try {
            (new UserPreferenceModel(Flight::db()))->enregistrer((int) $user['id_user'], $lang, $notif);
            $_SESSION['profile_notice'] = 'Préférences enregistrées.';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $globalError = 'Préférences non enregistrées.';
            if ($e instanceof Exception) {
                $globalError = $e->getMessage();
            }

            $_SESSION['preferences_errors'] = [
                '_global' => $globalError,
            ];
        }

        Flight::redirect('/profil', 303);
    }

    public static function bibliotheque()
    {
        $user = Flight::get('auth.user');
        $page = Helper::id(Flight::request()->query->page ?? 1);
        if (!$page) {
            $page = 1;
        }
        $result = (new OrderModel(Flight::db()))->bibliothequeUtilisateur((int) $user['id_user'], $page);

        Flight::render('profil/bibliotheque', array_merge($result, [
            'title' => 'Ma bibliothèque',
        ]));
    }
}
