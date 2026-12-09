<?php
class AuthMiddleware {
    private $roles;
    private $json;
    private $loginUrl;

    public function __construct(array $roles = ['Utilisateur', 'Gestionnaire', 'Admin'], $json = false, $loginUrl = '/login') {
        $this->roles = $roles;
        $this->json = $json;
        $this->loginUrl = $loginUrl;
    }

    private function deny($status, $message) {
        if ($this->json || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $data = ['success' => false, 'error' => $message];
            if ($status === 401) $data['login_url'] = $this->loginUrl;
            Flight::jsonHalt($data, $status);
        }
        if ($status === 401) {
            Flight::redirect($this->loginUrl);
            exit;
        }
        $html = Flight::view()->fetch('error', ['title' => 'Accès indisponible', 'message' => $message]);
        Flight::halt($status, $html);
    }

    public function before($params) {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::set('auth.user', null);
        $id = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            unset($_SESSION['user']);
            $this->deny(401, 'Connectez-vous pour accéder à cette page.');
        }
        try {
            // Le rôle est relu en base : une ancienne session ne conserve pas des droits retirés.
            $user = (new UserRepository(Flight::db()))->findById($id);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->deny(503, 'Vérification du compte indisponible. Réessayez plus tard.');
        }
        if (!$user) {
            unset($_SESSION['user']);
            $this->deny(401, 'Votre session a expiré. Connectez-vous à nouveau.');
        }
        $_SESSION['user'] = $user;
        if (!in_array($user['role'], $this->roles, true)) $this->deny(403, 'Vous n’avez pas accès à cette page.');
        Flight::set('auth.user', $user);
        return true;
    }
}
