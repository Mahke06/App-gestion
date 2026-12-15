<?php
class TrashRepository {
    private PDO $pdo;

    private const TABLES = [
        'jeu' => ['table' => 'product', 'id' => 'id_product', 'name' => 'nom_product', 'label' => 'jeu'],
        'categorie' => ['table' => 'category', 'id' => 'id_category', 'name' => 'nom_category', 'label' => 'catégorie'],
        'plateforme' => ['table' => 'platforme', 'id' => 'id_platforme', 'name' => 'nom_platforme', 'label' => 'plateforme'],
        'client' => ['table' => 'customer', 'id' => 'id_customer', 'name' => 'nom_customer', 'label' => 'client'],
        'compte' => ['table' => 'user', 'id' => 'id_user', 'name' => 'nom_user', 'label' => 'compte'],
    ];

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    private function requireStaff(int $actorId): array {
        $query = $this->pdo->prepare('SELECT u.id_user, r.libelle AS role
            FROM user u JOIN roles r ON r.id_role = u.id_role
            WHERE u.id_user = ? AND u.id_statut = 1 AND u.deleted_at IS NULL');
        $query->execute([$actorId]);
        $actor = $query->fetch();
        if (!$actor || !in_array($actor['role'], ['Gestionnaire', 'Admin'], true)) {
            throw new DomainException('Cette action est réservée à l’équipe de gestion.');
        }
        return $actor;
    }

    private function requireAdmin(int $actorId): array {
        $actor = $this->requireStaff($actorId);
        if ($actor['role'] !== 'Admin') {
            throw new DomainException('La suppression définitive est réservée à l’administrateur.');
        }
        return $actor;
    }

    public function listing(bool $includeAccounts): array {
        $rows = [];
        $queries = [
            "SELECT id_product AS id, 'jeu' AS type, nom_product AS label,
                    'Jeu' AS category, deleted_at, NULL AS detail
             FROM product WHERE id_statut=2 AND deleted_at IS NOT NULL",
            "SELECT id_category AS id, 'categorie' AS type, nom_category AS label,
                    'Catégorie' AS category, deleted_at, NULL AS detail
             FROM category WHERE id_statut=2 AND deleted_at IS NOT NULL",
            "SELECT id_platforme AS id, 'plateforme' AS type, nom_platforme AS label,
                    'Plateforme' AS category, deleted_at, NULL AS detail
             FROM platforme WHERE id_statut=2 AND deleted_at IS NOT NULL",
            "SELECT c.id_customer AS id, 'client' AS type, c.nom_customer AS label,
                    'Client' AS category, c.deleted_at, u.email AS detail
             FROM customer c JOIN user u ON u.id_user=c.id_user
             WHERE c.id_statut=2 AND c.deleted_at IS NOT NULL",
        ];
        if ($includeAccounts) {
            $queries[] = "SELECT u.id_user AS id, 'compte' AS type, u.nom_user AS label,
                    'Compte utilisateur' AS category, u.deleted_at, u.email || ' · ' || r.libelle AS detail
                FROM user u JOIN roles r ON r.id_role=u.id_role
                WHERE u.id_statut=2 AND u.deleted_at IS NOT NULL";
        }
        $query = $this->pdo->query(implode(' UNION ALL ', $queries) . ' ORDER BY deleted_at DESC, category, label');
        return $query->fetchAll();
    }

    private function details(string $type, int $id): array {
        if (!isset(self::TABLES[$type])) throw new DomainException('Type d’élément invalide.');
        $meta = self::TABLES[$type];
        $query = $this->pdo->prepare("SELECT {$meta['id']} AS id, {$meta['name']} AS name
            FROM {$meta['table']} WHERE {$meta['id']}=? AND id_statut=2 AND deleted_at IS NOT NULL");
        $query->execute([$id]);
        $row = $query->fetch();
        if (!$row) throw new DomainException('Cet élément n’est plus dans la corbeille.');
        return [$meta, $row];
    }

    public function restaurer(string $type, int $id, int $actorId): void {
        (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($type, $id, $actorId) {
            $actor = $this->requireStaff($actorId);
            if ($type === 'compte' && $actor['role'] !== 'Admin') {
                throw new DomainException('La restauration d’un compte est réservée à l’administrateur.');
            }
            [$meta, $row] = $this->details($type, $id);

            if ($type === 'jeu') {
                $query = $this->pdo->prepare('SELECT 1 FROM product p
                    JOIN category c ON c.id_category=p.id_category
                    JOIN platforme pl ON pl.id_platforme=p.id_platforme
                    WHERE p.id_product=? AND (c.id_statut<>1 OR c.deleted_at IS NOT NULL
                        OR pl.id_statut<>1 OR pl.deleted_at IS NOT NULL)');
                $query->execute([$id]);
                if ($query->fetchColumn()) {
                    throw new DomainException('Restaurez d’abord la catégorie et la plateforme de ce jeu.');
                }
            } elseif ($type === 'client') {
                $query = $this->pdo->prepare('SELECT 1 FROM customer c JOIN user u ON u.id_user=c.id_user
                    WHERE c.id_customer=? AND (u.id_statut<>1 OR u.deleted_at IS NOT NULL)');
                $query->execute([$id]);
                if ($query->fetchColumn()) throw new DomainException('Restaurez d’abord le compte lié à ce client.');
            }

            $query = $this->pdo->prepare("UPDATE {$meta['table']} SET id_statut=1, deleted_at=NULL
                WHERE {$meta['id']}=? AND id_statut=2 AND deleted_at IS NOT NULL");
            $query->execute([$id]);
            if ($query->rowCount() !== 1) throw new DomainException('Cet élément n’a pas pu être restauré.');

            $audit->enregistrer(new AuditLog(
                $actorId,
                'A restauré ' . $meta['label'] . ' « ' . $row['name'] . ' » (#' . $id . ')'
            ));
        });
    }

    public function supprimerDefinitivement(string $type, int $id, int $actorId): void {
        (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($type, $id, $actorId) {
            $this->requireAdmin($actorId);
            $this->deleteInTransaction($type, $id, $actorId, $audit);
        });
    }

    private function deleteInTransaction(string $type, int $id, int $actorId, AuditLogRepository $audit): void {
        [$meta, $row] = $this->details($type, $id);
        $references = [
            'jeu' => ['orderline', 'id_product', 'Ce jeu ne peut pas être supprimé définitivement car une commande en dépend.'],
            'categorie' => ['product', 'id_category', 'Cette catégorie ne peut pas être supprimée définitivement car des jeux en dépendent.'],
            'plateforme' => ['product', 'id_platforme', 'Cette plateforme ne peut pas être supprimée définitivement car des jeux en dépendent.'],
            'client' => ['orders', 'id_customer', 'Ce client ne peut pas être supprimé définitivement car des commandes en dépendent.'],
            'compte' => null,
        ];
        if ($type === 'compte') {
            $checks = [
                ['customer', 'id_user', 'Ce compte ne peut pas être supprimé définitivement car un client lui est lié.'],
                ['auditlog', 'id_user', 'Ce compte ne peut pas être supprimé définitivement car le journal des actions y fait référence.'],
                ['password_reset', 'id_user', 'Ce compte ne peut pas être supprimé définitivement car une réinitialisation de mot de passe y est liée.'],
                ['order_status_history', 'id_user', 'Ce compte ne peut pas être supprimé définitivement car l’historique des commandes y fait référence.'],
            ];
            foreach ($checks as [$table, $column, $message]) {
                $query = $this->pdo->prepare("SELECT 1 FROM {$table} WHERE {$column}=? LIMIT 1");
                $query->execute([$id]);
                if ($query->fetchColumn()) throw new DomainException($message);
            }
        } else {
            [$table, $column, $message] = $references[$type];
            $query = $this->pdo->prepare("SELECT 1 FROM {$table} WHERE {$column}=? LIMIT 1");
            $query->execute([$id]);
            if ($query->fetchColumn()) throw new DomainException($message);
        }

        if ($type === 'jeu') {
            $query = $this->pdo->prepare('DELETE FROM stock WHERE id_product=?');
            $query->execute([$id]);
        }
        $query = $this->pdo->prepare("DELETE FROM {$meta['table']} WHERE {$meta['id']}=? AND id_statut=2 AND deleted_at IS NOT NULL");
        $query->execute([$id]);
        if ($query->rowCount() !== 1) throw new DomainException('Cet élément n’a pas pu être supprimé définitivement.');

        $audit->enregistrer(new AuditLog(
            $actorId,
            'A supprimé définitivement ' . $meta['label'] . ' « ' . $row['name'] . ' » (#' . $id . ')'
        ));
    }

    public function viderCorbeille(int $actorId): array {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($actorId) {
            $this->requireAdmin($actorId);
            $remaining = $this->listing(true);
            $priority = ['jeu' => 0, 'client' => 1, 'categorie' => 2, 'plateforme' => 2, 'compte' => 3];
            usort($remaining, static fn($a, $b) => ($priority[$a['type']] <=> $priority[$b['type']]) ?: strcmp($a['label'], $b['label']));
            $deleted = 0;

            do {
                $progress = false;
                $next = [];
                foreach ($remaining as $item) {
                    try {
                        $this->deleteInTransaction($item['type'], (int)$item['id'], $actorId, $audit);
                        $deleted++;
                        $progress = true;
                    } catch (DomainException $e) {
                        $next[] = $item;
                    }
                }
                $remaining = $next;
            } while ($progress && $remaining);

            return ['deleted' => $deleted, 'retained' => count($remaining)];
        });
    }
}
