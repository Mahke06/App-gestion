<?php
class RegistrationConfirmation {
    public static function prepare(array $values, string $password): string {
        $token = bin2hex(random_bytes(32));
        $_SESSION['pending_registration'] = [
            'values' => ['nom_user' => $values['nom_user'], 'email' => $values['email']],
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'token_hash' => hash('sha256', $token),
            'expires_at' => time() + 600,
        ];
        $_SESSION['registration_link'] = [
            'url' => '/register/confirmation?token=' . $token,
            'expires_at' => time() + 30,
        ];
        return $token;
    }

    public static function find($token): ?array {
        $pending = $_SESSION['pending_registration'] ?? null;
        if ($pending && $pending['expires_at'] <= time()) {
            unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
            return null;
        }
        if (!$pending || !is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)
            || !hash_equals($pending['token_hash'], hash('sha256', $token))) return null;
        return $pending;
    }

    public static function confirm(UserRepository $repo, $token): int {
        $pending = self::find($token);
        if (!$pending) throw new DomainException('Ce lien est invalide ou expiré. Recommencez l’inscription.');
        $id = $repo->create($pending['values']['nom_user'], $pending['values']['email'], $pending['password_hash']);
        // Le verrou de session PHP protège aussi contre deux confirmations simultanées.
        unset($_SESSION['pending_registration'], $_SESSION['registration_link']);
        return $id;
    }
}
