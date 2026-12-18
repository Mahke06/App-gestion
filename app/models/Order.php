<?php

class OrderModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Applique les transitions dues depuis plus de 24 heures. */
    public function actualiserStatutsAutomatiques(): int
    {
        $ownsTransaction = !$this->pdo->inTransaction();

        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            $statuses = $this->pdo->query("SELECT libelle, id_statut
                FROM statut_commande
                WHERE libelle IN ('En attente', 'En retard', 'Annulée')")->fetchAll(PDO::FETCH_KEY_PAIR);

            foreach (['En attente', 'En retard', 'Annulée'] as $required) {
                if (!isset($statuses[$required])) {
                    throw new Exception('Un statut de commande est absent de la base : ' . $required . '.');
                }
            }

            $changed = 0;
            $transitions = [
                ['En attente', 'En retard'],
                ['En retard', 'Annulée'],
            ];

            foreach ($transitions as [$from, $to]) {
                $select = $this->pdo->prepare("SELECT id_order
                    FROM orders
                    WHERE id_statut = ?
                      AND statut_updated_at < datetime('now', '-24 hours')
                    ORDER BY id_order");
                $select->execute([(int) $statuses[$from]]);

                $ids = array_map('intval', $select->fetchAll(PDO::FETCH_COLUMN));

                $update = $this->pdo->prepare("UPDATE orders
                    SET id_statut = ?, statut_updated_at = CURRENT_TIMESTAMP
                    WHERE id_order = ?
                      AND id_statut = ?
                      AND statut_updated_at < datetime('now', '-24 hours')");

                $history = $this->pdo->prepare('INSERT INTO order_status_history(id_order, ancien_id_statut, nouveau_id_statut, id_user)
                    VALUES (?, ?, ?, NULL)');

                foreach ($ids as $id) {
                    $update->execute([(int) $statuses[$to], $id, (int) $statuses[$from]]);

                    if ($update->rowCount() === 1) {
                        $history->execute([$id, (int) $statuses[$from], (int) $statuses[$to]]);
                        $changed++;
                    }
                }
            }

            if ($ownsTransaction) {
                $this->pdo->commit();
            }

            return $changed;
        } catch (Throwable $e) {
            if ($ownsTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    public function createFromCart(array $user, array $cart)
    {
        if (($user['role'] ?? null) !== 'Utilisateur') {
            throw new Exception('Seuls les utilisateurs peuvent passer une commande.');
        }

        $errors = self::valider(['quantities' => $cart]);
        if ($errors) {
            throw new InvalidArgumentException(reset($errors));
        }

        $this->pdo->beginTransaction();

        try {
            if (!$cart) {
                throw new Exception('Votre panier est vide.');
            }

            $products = (new ProductModel($this->pdo))->findMany(array_keys($cart));

            if (count($products) !== count($cart)) {
                throw new Exception('Un jeu est devenu indisponible. Actualisez votre panier.');
            }

            foreach ($cart as $productId => $quantity) {
                if (!is_int($quantity) || $quantity < 1 || $quantity > 99) {
                    throw new Exception('Quantité invalide. Actualisez votre panier.');
                }

                if ($quantity > (int) $products[$productId]['stock']) {
                    throw new Exception('Stock insuffisant pour « ' . $products[$productId]['nom_product'] . ' ». Actualisez votre panier.');
                }
            }

            $query = $this->pdo->prepare('SELECT id_customer
                FROM customer
                WHERE id_user = ? AND id_statut = 1 AND deleted_at IS NULL
                ORDER BY id_customer
                LIMIT 1');
            $query->execute([$user['id_user']]);

            $customer = $query->fetchColumn();

            if ($customer === false) {
                $query = $this->pdo->prepare('INSERT INTO customer(id_user, nom_customer) VALUES (?, ?)');
                $query->execute([$user['id_user'], $user['nom_user']]);
                $customer = $this->pdo->lastInsertId();
            }

            $pendingStatus = $this->pdo->query("SELECT id_statut FROM statut_commande WHERE libelle = 'En attente'")->fetchColumn();

            if ($pendingStatus === false) {
                throw new Exception('Le statut de commande est absent de la base.');
            }

            $query = $this->pdo->prepare('INSERT INTO orders(id_customer, id_statut) VALUES (?, ?)');
            $query->execute([$customer, $pendingStatus]);

            $id = (int) $this->pdo->lastInsertId();

            $history = $this->pdo->prepare(
                'INSERT INTO order_status_history(id_order, ancien_id_statut, nouveau_id_statut, id_user)
                 VALUES (?, NULL, ?, ?)'
            );
            $history->execute([$id, $pendingStatus, (int) $user['id_user']]);

            $line = $this->pdo->prepare('INSERT INTO orderline(id_order, id_product, qte, prix_unitaire) VALUES (?, ?, ?, ?)');
            $total = 0;

            foreach ($cart as $productId => $quantity) {
                $price = (float) $products[$productId]['prix'];
                $line->execute([$id, $productId, $quantity, $price]);
                $total += $quantity * $price;
            }

            $this->pdo->commit();

            return compact('id', 'total');
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Une commande ne peut changer que tant qu'elle est en attente.
    public function modifier($id, $userId, array $quantities, $action, ?int $actorUserId = null)
    {
        $this->pdo->beginTransaction();

        try {
            // SQLite : prendre le verrou d’écriture avant de lire la commande.
            // Deux paiements simultanés relisent ainsi le statut après le premier.
            $lock = $this->pdo->prepare('UPDATE orders SET id_statut = id_statut WHERE id_order = ?');
            $lock->execute([$id]);

            $order = $this->find($id, $userId);

            if (!$order) {
                throw new Exception('Commande introuvable.');
            }

            if ($order['statut'] !== 'En attente') {
                throw new Exception('Cette commande ne peut plus être modifiée.');
            }

            if ($action === 'modifier') {
                $errors = self::valider(['quantities' => $quantities]);
                if ($errors) {
                    throw new InvalidArgumentException(reset($errors));
                }

                $known = array_map('strval', array_column($order['lines'], 'id_product'));
                $submitted = array_map('strval', array_keys($quantities));

                $countsAreDifferent = false;
                if (count($quantities) !== count($known)) {
                    $countsAreDifferent = true;
                }

                $hasUnknownItems = false;
                if (array_diff($submitted, $known)) {
                    $hasUnknownItems = true;
                }

                if ($countsAreDifferent || $hasUnknownItems) {
                    throw new Exception('Les articles ont changé. Rechargez la commande.');
                }

                $kept = 0;

                foreach ($quantities as $quantity) {
                    $q = filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);

                    if ($q === false) {
                        throw new Exception('Choisissez une quantité entre 0 et 99.');
                    }

                    $kept += $q;
                }

                if (!$kept) {
                    throw new Exception('Gardez au moins un article ou annulez la commande.');
                }

                foreach ($order['lines'] as $line) {
                    $requestedQuantity = (int) $quantities[$line['id_product']];

                    if (!$line['disponible'] && $requestedQuantity > 0) {
                        throw new Exception('Retirez le jeu indisponible « ' . $line['nom_product'] . ' » ou annulez la commande.');
                    }

                    if ($requestedQuantity > (int) $line['stock']) {
                        throw new Exception('Stock insuffisant pour « ' . $line['nom_product'] . ' ».');
                    }
                }

                foreach ($quantities as $productId => $quantity) {
                    // Le prix enregistré reste inchangé, même si le catalogue évolue.
                    $quantityValue = (int) $quantity;

                    if ($quantityValue === 0) {
                        $query = $this->pdo->prepare('DELETE FROM orderline WHERE id_order = ? AND id_product = ?');
                        $query->execute([$id, $productId]);
                    } else {
                        $query = $this->pdo->prepare('UPDATE orderline SET qte = ? WHERE id_order = ? AND id_product = ?');
                        $query->execute([$quantityValue, $id, $productId]);
                    }
                }
            } else {
                if (!in_array($action, ['payer', 'annuler'], true)) {
                    throw new Exception('Action inconnue.');
                }

                $hasUnavailableLine = false;
                foreach ($order['lines'] as $line) {
                    if (!$line['disponible']) {
                        $hasUnavailableLine = true;
                        break;
                    }
                }

                if ($action === 'payer' && (!$order['lines'] || $hasUnavailableLine)) {
                    throw new Exception('Un jeu de cette commande est indisponible. Modifiez ou annulez la commande.');
                }

                if ($action === 'payer') {
                    $stocks = new StockModel($this->pdo);

                    foreach ($order['lines'] as $line) {
                        if ((int) $line['qte'] > (int) $line['stock']) {
                            throw new Exception('Stock insuffisant pour « ' . $line['nom_product'] . ' ». Modifiez la commande avant de payer.');
                        }

                        $stocks->retirer((int) $line['id_product'], (int) $line['qte']);
                    }
                }

                $status = 'Annulée';
                if ($action === 'payer') {
                    $status = 'Payée';
                }

                $query = $this->pdo->prepare('UPDATE orders
                    SET id_statut = (SELECT id_statut FROM statut_commande WHERE libelle = ?),
                        statut_updated_at = CURRENT_TIMESTAMP
                    WHERE id_order = ? AND id_statut = ?');
                $query->execute([$status, $id, $order['id_statut']]);

                if ($query->rowCount() !== 1) {
                    throw new Exception('Le statut de la commande a changé.');
                }

                $newStatusIdQuery = $this->pdo->prepare('SELECT id_statut FROM statut_commande WHERE libelle = ?');
                $newStatusIdQuery->execute([$status]);
                $newStatusId = $newStatusIdQuery->fetchColumn();

                if ($newStatusId === false) {
                    throw new Exception('Le statut de commande est absent de la base.');
                }

                $historyActorId = $actorUserId;
                if ($historyActorId === null) {
                    $historyActorId = (int) $order['id_user'];
                }

                $history = $this->pdo->prepare(
                    'INSERT INTO order_status_history(id_order, ancien_id_statut, nouveau_id_statut, id_user)
                     VALUES (?, ?, ?, ?)'
                );
                $history->execute([
                    $id,
                    (int) $order['id_statut'],
                    (int) $newStatusId,
                    $historyActorId,
                ]);
            }

            $updated = $this->find($id, $userId);
            $total = $updated['total'];

            $this->pdo->commit();

            return [
                'id' => (int) $id,
                'total' => $total,
            ];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    public function statuses()
    {
        return $this->pdo->query("SELECT id_statut, libelle
            FROM statut_commande
            ORDER BY CASE libelle
                WHEN 'En attente' THEN 1
                WHEN 'En retard' THEN 2
                WHEN 'Payée' THEN 3
                WHEN 'Annulée' THEN 4
                ELSE 5
            END")->fetchAll();
    }

    public function creerPourApi(array $data): array
    {
        $customerId = filter_var($data['id_customer'] ?? null, FILTER_VALIDATE_INT);
        $quantities = $data['quantities'] ?? null;
        if (!$customerId || !is_array($quantities) || !$quantities) {
            throw new InvalidArgumentException('Envoyez id_customer et une liste quantities non vide.');
        }

        $query = $this->pdo->prepare('SELECT u.id_user, u.nom_user, r.libelle AS role
            FROM customer c
            JOIN user u ON u.id_user = c.id_user
            JOIN roles r ON r.id_role = u.id_role
            WHERE c.id_customer = ? AND c.id_statut = 1 AND c.deleted_at IS NULL');
        $query->execute([$customerId]);
        $user = $query->fetch();
        if (!$user || $user['role'] !== 'Utilisateur') {
            throw new InvalidArgumentException('Client introuvable.');
        }

        return $this->createFromCart($user, $quantities);
    }

    
    public function modifierPourApi(int $id, array $data): bool
    {
        if (!$this->find($id, null)) {
            return false;
        }

        $quantities = $data['quantities'] ?? null;
        if (!is_array($quantities)) {
            throw new InvalidArgumentException('Envoyez les nouvelles quantites dans quantities.');
        }

        $this->modifier($id, null, $quantities, 'modifier');
        return true;
    }

   
    public function supprimerPourApi(int $id): bool
    {
        if (!$this->find($id, null)) {
            return false;
        }

        $this->modifier($id, null, [], 'annuler');
        return true;
    }

    public function filterCustomers()
    {
        // Les clients supprimés restent disponibles pour filtrer leurs anciennes commandes.
        return $this->pdo->query('SELECT c.id_customer, c.nom_customer, c.deleted_at
            FROM customer c
            WHERE EXISTS (SELECT 1 FROM orders o WHERE o.id_customer = c.id_customer)
            ORDER BY c.nom_customer COLLATE NOCASE, c.id_customer')->fetchAll();
    }

    public function listing($userId, $page, array $filters = [], ?int $limit = null, ?int $offset = null)
    {
        $conditions = [];
        $params = [];

        if ($userId !== null) {
            $conditions[] = 'c.id_user = ?';
            $params[] = (int) $userId;
        }

        if (!empty($filters['from'])) {
            $conditions[] = 'o.created_at >= ?';
            $params[] = $filters['from'];
        }

        if (!empty($filters['until'])) {
            $conditions[] = 'o.created_at < ?';
            $params[] = $filters['until'];
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'o.id_statut = ?';
            $params[] = (int) $filters['status'];
        }

        if (!empty($filters['statut'])) {
            $conditions[] = 'o.id_statut = (SELECT id_statut FROM statut_commande WHERE libelle = ?)';
            $params[] = $filters['statut'];
        }

        // Le filtre client ne remplace jamais le contrôle du propriétaire.
        if ($userId === null && !empty($filters['client'])) {
            $conditions[] = 'o.id_customer = ?';
            $params[] = (int) $filters['client'];
        }

        $where = '';
        if ($conditions) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        $count = $this->pdo->prepare('SELECT COUNT(*)
            FROM orders o
            JOIN customer c ON c.id_customer = o.id_customer' . $where);
        $count->execute($params);

        $total = (int) $count->fetchColumn();
        $limit = $limit === null ? 25 : max(1, min(100, $limit));
        $pages = max(1, (int) ceil($total / $limit));
        if ($offset === null) {
            $page = min(max(1, $page), $pages);
            $offset = ($page - 1) * $limit;
        } else {
            $offset = max(0, $offset);
            $page = (int) floor($offset / $limit) + 1;
        }

        $sorts = [
            'date_desc' => 'o.created_at DESC, o.id_order DESC',
            'date_asc' => 'o.created_at ASC, o.id_order ASC',
            'amount_asc' => 'total ASC, o.created_at DESC, o.id_order DESC',
            'amount_desc' => 'total DESC, o.created_at DESC, o.id_order DESC',
        ];

        $sort = 'date_desc';
        if (is_string($filters['sort'] ?? null)) {
            $sort = $filters['sort'];
        }

        $orderBy = $sorts['date_desc'];
        if (isset($sorts[$sort])) {
            $orderBy = $sorts[$sort];
        }

        $query = $this->pdo->prepare("SELECT o.id_order, o.id_statut, o.created_at, s.libelle AS statut, c.nom_customer,
                COALESCE(SUM(ol.qte), 0) AS articles,
                CASE
                    WHEN s.libelle = 'Annulée' THEN 0
                    ELSE COALESCE(SUM(ol.qte * ol.prix_unitaire), 0)
                END AS total
            FROM orders o
            JOIN statut_commande s ON s.id_statut = o.id_statut
            JOIN customer c ON c.id_customer = o.id_customer
            LEFT JOIN orderline ol ON ol.id_order = o.id_order" . $where . "
            GROUP BY o.id_order, o.id_statut, o.created_at, s.libelle, c.nom_customer
            ORDER BY " . $orderBy . '
            LIMIT ? OFFSET ?');

        foreach ($params as $index => $value) {
            $paramType = PDO::PARAM_STR;
            if (is_int($value)) {
                $paramType = PDO::PARAM_INT;
            }

            $query->bindValue($index + 1, $value, $paramType);
        }

        $query->bindValue(count($params) + 1, $limit, PDO::PARAM_INT);
        $query->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $query->execute();

        return [
            'orders' => $query->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    public function listerPourApi(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $limite = $limite === null ? 10 : max(1, min(100, $limite));
        $decalage = max(0, $decalage);
        $page = (int) floor($decalage / $limite) + 1;
        $resultat = $this->listing(null, $page, ['statut' => $statut], $limite, $decalage);

        return $resultat['orders'];
    }

    public function compter(?string $statut = null): int
    {
        if ($statut === null || $statut === '') {
            return (int) $this->pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        }

        $query = $this->pdo->prepare('SELECT COUNT(*)
            FROM orders o
            WHERE o.id_statut = (SELECT id_statut FROM statut_commande WHERE libelle = ?)');
        $query->execute([$statut]);

        return (int) $query->fetchColumn();
    }

    public function bibliothequeUtilisateur($userId, $page = 1, $limit = 24)
    {
        $count = $this->pdo->prepare("SELECT COUNT(DISTINCT ol.id_product)
            FROM orders o
            JOIN customer c ON c.id_customer = o.id_customer
            JOIN orderline ol ON ol.id_order = o.id_order
            WHERE o.id_statut = (SELECT id_statut FROM statut_commande WHERE libelle = 'Payée')
              AND c.id_user = ?");
        $count->execute([$userId]);

        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $limit));
        $page = min(max(1, $page), $pages);

        $query = $this->pdo->prepare("SELECT p.*, pl.nom_platforme, c.nom_category, owned.last_order
            FROM product p
            JOIN platforme pl ON pl.id_platforme = p.id_platforme
            JOIN category c ON c.id_category = p.id_category
            JOIN (
                SELECT ol.id_product, MAX(o.id_order) AS last_order
                FROM orders o
                JOIN customer customer ON customer.id_customer = o.id_customer
                JOIN orderline ol ON ol.id_order = o.id_order
                WHERE o.id_statut = (SELECT id_statut FROM statut_commande WHERE libelle = 'Payée')
                  AND customer.id_user = ?
                GROUP BY ol.id_product
            ) owned ON owned.id_product = p.id_product
            ORDER BY owned.last_order DESC, p.id_product ASC
            LIMIT ? OFFSET ?");

        $query->bindValue(1, $userId, PDO::PARAM_INT);
        $query->bindValue(2, $limit, PDO::PARAM_INT);
        $query->bindValue(3, ($page - 1) * $limit, PDO::PARAM_INT);
        $query->execute();

        return [
            'products' => $query->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    public function resumeAchatsUtilisateur($userId)
    {
        $library = $this->bibliothequeUtilisateur($userId, 1, 4);

        $recent = $this->pdo->prepare("SELECT o.id_order,
                COALESCE(SUM(ol.qte * ol.prix_unitaire), 0) AS total,
                COUNT(ol.id_product) AS games_count,
                (
                    SELECT p.nom_product
                    FROM orderline first_line
                    JOIN product p ON p.id_product = first_line.id_product
                    WHERE first_line.id_order = o.id_order
                    ORDER BY first_line.id_product
                    LIMIT 1
                ) AS first_game,
                (
                    SELECT p.img
                    FROM orderline first_line
                    JOIN product p ON p.id_product = first_line.id_product
                    WHERE first_line.id_order = o.id_order
                    ORDER BY first_line.id_product
                    LIMIT 1
                ) AS img
            FROM orders o
            JOIN customer c ON c.id_customer = o.id_customer
            LEFT JOIN orderline ol ON ol.id_order = o.id_order
            WHERE o.id_statut = (SELECT id_statut FROM statut_commande WHERE libelle = 'Payée')
              AND c.id_user = ?
            GROUP BY o.id_order
            ORDER BY o.id_order DESC
            LIMIT 3");
        $recent->execute([$userId]);

        return [
            'nombre_jeux_achetes' => $library['total'],
            'jeux_recents' => $library['products'],
            'achats_recents' => $recent->fetchAll(),
        ];
    }

    public function find($id, $userId)
    {
        $ownerCondition = '';
        $params = [$id];

        if ($userId !== null) {
            $ownerCondition = ' AND c.id_user = ?';
            $params[] = $userId;
        }

        $query = $this->pdo->prepare('SELECT o.id_order, o.id_statut, o.created_at, s.libelle AS statut,
                o.statut_updated_at, c.nom_customer, u.id_user, u.email
            FROM orders o
            JOIN statut_commande s ON s.id_statut = o.id_statut
            JOIN customer c ON c.id_customer = o.id_customer
            JOIN user u ON u.id_user = c.id_user
            WHERE o.id_order = ?' . $ownerCondition);
        $query->execute($params);

        $order = $query->fetch();

        if (!$order) {
            return false;
        }

        $lines = $this->pdo->prepare('SELECT p.id_product, p.nom_product, p.img, pl.nom_platforme, ol.qte, ol.prix_unitaire,
                COALESCE(st.quantite, 0) AS stock,
                (
                    p.id_statut = 1
                    AND p.deleted_at IS NULL
                    AND cat.id_statut = 1
                    AND cat.deleted_at IS NULL
                    AND pl.id_statut = 1
                    AND pl.deleted_at IS NULL
                ) AS disponible
            FROM orderline ol
            JOIN product p ON p.id_product = ol.id_product
            JOIN category cat ON cat.id_category = p.id_category
            JOIN platforme pl ON pl.id_platforme = p.id_platforme
            LEFT JOIN stock st ON st.id_product = p.id_product
            WHERE ol.id_order = ?
            ORDER BY p.nom_product');
        $lines->execute([$id]);

        $order['lines'] = $lines->fetchAll();

        $total = 0.0;
        foreach ($order['lines'] as $line) {
            $total += $line['qte'] * $line['prix_unitaire'];
        }

        if ($order['statut'] === 'Annulée') {
            $total = 0.0;
        }

        $order['total'] = (float) $total;

        return $order;
    }

    public function historiqueStatuts(int $idOrder): array
    {
        $query = $this->pdo->prepare("SELECT h.changed_at,
                old_status.libelle AS ancien_statut,
                new_status.libelle AS nouveau_statut,
                COALESCE(u.nom_user, 'Automatique') AS utilisateur
            FROM order_status_history h
            LEFT JOIN statut_commande old_status ON old_status.id_statut = h.ancien_id_statut
            JOIN statut_commande new_status ON new_status.id_statut = h.nouveau_id_statut
            LEFT JOIN user u ON u.id_user = h.id_user
            WHERE h.id_order = ?
            ORDER BY h.changed_at, h.id_history");
        $query->execute([$idOrder]);

        return $query->fetchAll();
    }



    
    public static function valider(array $data): array
    {
        $erreurs = [];
        $quantities = $data['quantities'] ?? null;

        if (!is_array($quantities) || !$quantities) {
            $erreurs['quantities'] = 'Ajoutez au moins un article.';
            return $erreurs;
        }

        foreach ($quantities as $productId => $quantity) {
            if (!filter_var($productId, FILTER_VALIDATE_INT) || (int) $productId < 1) {
                $erreurs['quantities'] = 'Identifiant de produit invalide.';
                break;
            }

            $validQuantity = filter_var($quantity, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 99],
            ]);
            if ($validQuantity === false) {
                $erreurs['quantities'] = 'Chaque quantite doit etre comprise entre 0 et 99.';
                break;
            }
        }

        // TODO : statut parmi une liste autorisee, date au format AAAA-MM-JJ
        return $erreurs;
    }

}
