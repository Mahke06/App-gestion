<?php
class PasswordResetService {
    public const DUREE_JETON = 30;
    public const FENETRE_LIMITE = 30;
    public const MAX_DEMANDES = 1;
    public const DUREE_FORMULAIRE = 300;

    private PasswordResetRepository $resets;
    private UserRepository $users;

    public function __construct(PDO $pdo) {
        $this->resets = new PasswordResetRepository($pdo);
        $this->users = new UserRepository($pdo);
    }

    public function demanderReinitialisation(string $email): ?array {
        $user = $this->users->findByEmail(strtolower(trim($email)));
        if (!$user) return null;

        $since = gmdate('Y-m-d H:i:s', time() - self::FENETRE_LIMITE);
        if ($this->resets->compterDemandesDepuis((int)$user['id_user'], $since) >= self::MAX_DEMANDES) return null;

        $token = $this->resets->creerJeton((int)$user['id_user'], self::DUREE_JETON);
        return [
            'url' => '/reset-password?token=' . rawurlencode($token),
            'expires_at' => time() + self::DUREE_JETON,
        ];
    }

    public function jetonValide(string $token): bool {
        return $this->resets->trouverValide($token) !== null;
    }

    public function reinitialiserMotDePasse(string $token, string $motDePasse, bool $formulaireOuvertAvantExpiration = false): void {
        $this->resets->reinitialiser(
            $token,
            password_hash($motDePasse, PASSWORD_DEFAULT),
            $formulaireOuvertAvantExpiration
        );
    }
}
