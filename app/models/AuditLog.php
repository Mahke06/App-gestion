<?php

class AuditLog
{
    public ?int $id_auditlog = null;
    public ?string $date_creation = null;
    public int $id_user;
    public string $activite;
    public ?string $commentaire;

    public function __construct(int $idUser, string $activite, ?string $commentaire = null)
    {
        if ($idUser < 1 || trim($activite) === '') {
            throw new Exception('Action ou auteur invalide.');
        }

        $this->id_user = $idUser;
        $this->activite = trim($activite);
        $this->commentaire = self::validerCommentaire($commentaire);
    }

    public static function validerCommentaire($value): ?string
    {
        if ($value !== null && !is_string($value)) {
            throw new Exception('Commentaire invalide.');
        }

        $value = trim($value ?? '');

        $length = strlen($value);
        if (function_exists('mb_strlen')) {
            $length = mb_strlen($value);
        }
        if ($length > 1000) {
            throw new Exception('Le commentaire ne peut pas dépasser 1 000 caractères.');
        }

        if ($value === '') {
            return null;
        }

        return $value;
    }

    public static function creation(int $auteur, string $element, ?string $details = null): self
    {
        return new AuditLog($auteur, 'A créé ' . $element, $details);
    }

    public static function modification(int $auteur, string $element, ?string $details = null): self
    {
        return new AuditLog($auteur, 'A modifié ' . $element, $details);
    }

    public static function suppression(int $auteur, string $element, ?string $commentaire = null): self
    {
        return new AuditLog($auteur, 'A supprimé ' . $element, $commentaire);
    }

    public static function connexionEchouee(int $auteur, ?string $details = null): self
    {
        return new AuditLog($auteur, 'Connexion échouée', $details);
    }
}

class AuditLogModel
{
    public const ACTIONS = [
        'creation' => 'Création',
        'modification' => 'Modification',
        'suppression' => 'Suppression',
        'connexion' => 'Connexion échouée',
    ];

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function enregistrer(AuditLog $action): void
    {
        $query = $this->pdo->prepare('INSERT INTO auditlog(id_user, activite, commentaire) VALUES (?, ?, ?)');
        $query->execute([$action->id_user, $action->activite, $action->commentaire]);

        $action->id_auditlog = (int) $this->pdo->lastInsertId();
    }

    public function authors(): array
    {
        return $this->pdo->query('SELECT u.id_user, u.nom_user, u.deleted_at
            FROM user u
            WHERE EXISTS (SELECT 1 FROM auditlog a WHERE a.id_user = u.id_user)
            ORDER BY u.nom_user COLLATE NOCASE, u.id_user')->fetchAll();
    }

    public function listing(array $filters, int $page): array
    {
        $conditions = [];
        $params = [];

        if (!empty($filters['from'])) {
            $conditions[] = 'a.date_creation >= ?';
            $params[] = $filters['from'];
        }

        if (!empty($filters['until'])) {
            $conditions[] = 'a.date_creation < ?';
            $params[] = $filters['until'];
        }

        if (!empty($filters['author'])) {
            $conditions[] = 'a.id_user = ?';
            $params[] = $filters['author'];
        }

        $prefixes = [
            'creation' => 'A créé %',
            'modification' => 'A modifié %',
            'suppression' => 'A supprimé %',
            'connexion' => 'Connexion échouée%',
        ];

        if (!empty($filters['action'])) {
            if (!isset($prefixes[$filters['action']])) {
                throw new Exception('Choisissez une action de la liste.');
            }

            $conditions[] = 'a.activite LIKE ?';
            $params[] = $prefixes[$filters['action']];
        }

        $where = '';
        if ($conditions) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        $query = $this->pdo->prepare('SELECT COUNT(*) FROM auditlog a' . $where);
        $query->execute($params);

        $total = (int) $query->fetchColumn();
        $pages = max(1, (int) ceil($total / 25));
        $page = min(max(1, $page), $pages);

        $query = $this->pdo->prepare('SELECT a.*, u.nom_user, u.deleted_at AS author_deleted_at
            FROM auditlog a
            JOIN user u ON u.id_user = a.id_user' . $where . '
            ORDER BY a.date_creation DESC, a.id_auditlog DESC
            LIMIT 25 OFFSET ?');

        foreach ($params as $index => $value) {
            $paramType = PDO::PARAM_STR;
            if (is_int($value)) {
                $paramType = PDO::PARAM_INT;
            }

            $query->bindValue($index + 1, $value, $paramType);
        }

        $query->bindValue(count($params) + 1, ($page - 1) * 25, PDO::PARAM_INT);
        $query->execute();

        return [
            'activities' => $query->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    public function transaction(callable $operation)
    {
        $this->pdo->beginTransaction();

        try {
            $result = $operation($this);
            $this->pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
