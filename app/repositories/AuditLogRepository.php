<?php
class AuditLogRepository {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function enregistrer(AuditLog $action): void {
        $query = $this->pdo->prepare('INSERT INTO auditlog(id_user, activite, commentaire) VALUES (?, ?, ?)');
        $query->execute([$action->id_user, $action->activite, $action->commentaire]);
        $action->id_auditlog = (int)$this->pdo->lastInsertId();
    }

    // Si le journal échoue, l'action est annulée aussi.
    public function transaction(callable $operation) {
        $this->pdo->beginTransaction();
        try {
            $result = $operation($this);
            $this->pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
}
