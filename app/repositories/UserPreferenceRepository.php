<?php
class UserPreferenceRepository {
    public const LANGUES = ['fr', 'en'];

    private PDO $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function trouverPourUtilisateur(int $idUser): array {
        $query = $this->pdo->prepare(
            'SELECT lang AS language, notifications_active AS notifications_enabled
             FROM user_preference WHERE id_user = ?'
        );
        $query->execute([$idUser]);
        $preferences = $query->fetch();
        return $preferences ?: ['language' => 'fr', 'notifications_enabled' => 1];
    }

    public function enregistrer(int $idUser, string $language, bool $notificationsEnabled): void {
        if ($idUser < 1) throw new DomainException('Compte utilisateur invalide.');
        if (!in_array($language, self::LANGUES, true)) throw new DomainException('Choisissez une langue disponible.');

        $query = $this->pdo->prepare('INSERT INTO user_preference(id_user, lang, notifications_active)
            VALUES (?, ?, ?)
            ON CONFLICT(id_user) DO UPDATE SET
                lang=excluded.lang,
                notifications_active=excluded.notifications_active,
                updated_at=CURRENT_TIMESTAMP');
        $query->execute([$idUser, $language, $notificationsEnabled ? 1 : 0]);
    }
}
