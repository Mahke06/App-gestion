<?php

class CustomerModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function users()
    {
        return $this->pdo->query('SELECT id_user, nom_user, email
            FROM user
            WHERE id_statut = 1 AND deleted_at IS NULL
            ORDER BY nom_user')->fetchAll();
    }

    public function listing($page)
    {
        $total = (int) $this->pdo->query('SELECT COUNT(*)
            FROM customer
            WHERE id_statut = 1 AND deleted_at IS NULL')->fetchColumn();

        $pages = max(1, (int) ceil($total / 25));
        $page = min(max(1, $page), $pages);

        $query = $this->pdo->prepare('SELECT c.*, u.email,
                (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id_customer) AS orders_count
            FROM customer c
            JOIN user u ON u.id_user = c.id_user
            WHERE c.id_statut = 1 AND c.deleted_at IS NULL
            ORDER BY c.id_customer DESC
            LIMIT 25 OFFSET ?');

        $query->bindValue(1, ($page - 1) * 25, PDO::PARAM_INT);
        $query->execute();

        return [
            'customers' => $query->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    public function find($id)
    {
        $query = $this->pdo->prepare('SELECT c.*,
                (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id_customer) AS orders_count
            FROM customer c
            WHERE c.id_customer = ? AND c.id_statut = 1 AND c.deleted_at IS NULL');
        $query->execute([$id]);

        return $query->fetch();
    }

    public function detail($id)
    {
        $customer = $this->pdo->prepare('SELECT c.*, u.nom_user, u.email,
                (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id_customer) AS orders_count
            FROM customer c
            JOIN user u ON u.id_user = c.id_user
            WHERE c.id_customer = ? AND c.id_statut = 1 AND c.deleted_at IS NULL');
        $customer->execute([$id]);

        $row = $customer->fetch();

        if (!$row) {
            return null;
        }

        $orders = $this->pdo->prepare('SELECT o.id_order,
                COALESCE(SUM(ol.qte), 0) AS articles,
                CASE
                    WHEN s.libelle = \'Annulée\' THEN 0
                    ELSE COALESCE(SUM(ol.qte * ol.prix_unitaire), 0)
                END AS total
            FROM orders o
            JOIN statut_commande s ON s.id_statut = o.id_statut
            LEFT JOIN orderline ol ON ol.id_order = o.id_order
            WHERE o.id_customer = ?
            GROUP BY o.id_order, s.libelle
            ORDER BY o.id_order DESC
            LIMIT 10');
        $orders->execute([$id]);

        $row['orders'] = $orders->fetchAll();

        return $row;
    }

    public function save($id, $name, $userId, int $actorId)
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $name, $userId, $actorId) {
            if ($id) {
                $customer = $this->find($id);

                if (!$customer) {
                    throw new Exception('Ce client n’existe plus.');
                }

                $hasOrders = false;
                if ((int) $customer['orders_count'] > 0) {
                    $hasOrders = true;
                }

                $sameUser = false;
                if ((int) $customer['id_user'] === $userId) {
                    $sameUser = true;
                }

                if ($hasOrders && !$sameUser) {
                    throw new Exception('Le compte lié ne peut plus changer : ce client possède des commandes.');
                }

                $query = $this->pdo->prepare('UPDATE customer
                    SET nom_customer = ?, id_user = ?
                    WHERE id_customer = ?');
                $query->execute([$name, $userId, $id]);

                $details = 'Nom : ' . $customer['nom_customer'] . ' → ' . $name
                    . ' ; compte : #' . $customer['id_user'] . ' → #' . $userId;

                $audit->enregistrer(AuditLog::modification($actorId, 'le client #' . $id, $details));
            } else {
                $query = $this->pdo->prepare('INSERT INTO customer(nom_customer, id_user) VALUES (?, ?)');
                $query->execute([$name, $userId]);

                $id = (int) $this->pdo->lastInsertId();

                $audit->enregistrer(AuditLog::creation(
                    $actorId,
                    'le client « ' . $name . ' » (#' . $id . ')',
                    'Compte lié : #' . $userId
                ));
            }

            return $id;
        });
    }

    public function delete($id, int $actorId, ?string $comment = null)
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $customer = $this->find($id);

            if (!$customer) {
                throw new Exception('Ce client n’existe plus.');
            }

            $reference = $this->pdo->prepare('SELECT 1 FROM orders WHERE id_customer = ? LIMIT 1');
            $reference->execute([$id]);

            if ($reference->fetchColumn()) {
                throw new Exception('Ce client ne peut pas être supprimé car des commandes en dépendent.');
            }

            $query = $this->pdo->prepare('UPDATE customer
                SET deleted_at = CURRENT_TIMESTAMP, id_statut = 2
                WHERE id_customer = ? AND id_statut = 1 AND deleted_at IS NULL');
            $query->execute([$id]);

            if (!$query->rowCount()) {
                throw new Exception('Ce client est déjà supprimé ou n’existe plus.');
            }

            $audit->enregistrer(AuditLog::suppression(
                $actorId,
                'le client « ' . $customer['nom_customer'] . ' » (#' . $id . ')',
                $comment
            ));
        });
    }
}
