<?php
class OrderRepository {
    private $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function createFromCart(array $user, array $cart) {
        if (($user['role'] ?? null) !== 'Utilisateur') {
            throw new DomainException('Seuls les utilisateurs peuvent passer une commande.');
        }
        $this->pdo->beginTransaction();
        try {
            if (!$cart) throw new DomainException('Votre panier est vide.');
            $products = (new ProductRepository($this->pdo))->findMany(array_keys($cart));
            if (count($products) !== count($cart)) {
                throw new DomainException('Un jeu est devenu indisponible. Actualisez votre panier.');
            }
            foreach ($cart as $quantity) {
                if (!is_int($quantity) || $quantity < 1 || $quantity > 99) throw new DomainException('Quantité invalide. Actualisez votre panier.');
            }
            $query = $this->pdo->prepare('SELECT id_customer FROM customer WHERE id_user = ? ORDER BY id_customer LIMIT 1');
            $query->execute([$user['id_user']]);
            $customer = $query->fetchColumn();
            if ($customer === false) {
                $query = $this->pdo->prepare('INSERT INTO customer(id_user, nom_customer) VALUES (?, ?)');
                $query->execute([$user['id_user'], $user['nom_user']]);
                $customer = $this->pdo->lastInsertId();
            }
            $paidStatus = $this->pdo->query("SELECT id_statut FROM statut_commande WHERE libelle='Payée'")->fetchColumn();
            if ($paidStatus === false) throw new DomainException('Le statut de paiement est absent de la base.');
            $query = $this->pdo->prepare('INSERT INTO orders(id_customer, id_statut) VALUES (?, ?)');
            $query->execute([$customer, $paidStatus]);
            $id = (int)$this->pdo->lastInsertId();
            $line = $this->pdo->prepare('INSERT INTO orderline(id_order, id_product, qte, prix_unitaire) VALUES (?, ?, ?, ?)');
            $total = 0;
            foreach ($cart as $productId => $quantity) {
                $price = (float)$products[$productId]['prix'];
                $line->execute([$id, $productId, $quantity, $price]);
                $total += $quantity * $price;
            }
            $audit = $this->pdo->prepare('INSERT INTO auditlog(id_user, activite, commentaire) VALUES (?, ?, ?)');
            $audit->execute([$user['id_user'], 'Paiement simulé', 'Commande #' . $id]);
            $this->pdo->commit();
            return compact('id', 'total');
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function listing($userId, $page) {
        $where = $userId === null ? '' : ' WHERE c.id_user = ?';
        $params = $userId === null ? [] : [$userId];
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM orders o JOIN customer c ON c.id_customer = o.id_customer' . $where);
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $pages = max(1, (int)ceil($total / 25));
        $page = min(max(1, $page), $pages);
        $query = $this->pdo->prepare('SELECT o.id_order, o.id_statut, o.created_at, s.libelle AS statut, c.nom_customer,
                COALESCE(SUM(ol.qte), 0) AS articles,
                COALESCE(SUM(ol.qte * ol.prix_unitaire), 0) AS total
            FROM orders o
            JOIN statut_commande s ON s.id_statut=o.id_statut
            JOIN customer c ON c.id_customer = o.id_customer
            LEFT JOIN orderline ol ON ol.id_order = o.id_order' . $where . '
            GROUP BY o.id_order, o.id_statut, o.created_at, s.libelle, c.nom_customer
            ORDER BY o.id_order DESC LIMIT 25 OFFSET ?');
        foreach ($params as $index => $value) $query->bindValue($index + 1, $value, PDO::PARAM_INT);
        $query->bindValue(count($params) + 1, ($page - 1) * 25, PDO::PARAM_INT);
        $query->execute();
        return ['orders' => $query->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function bibliothequeUtilisateur($userId, $page = 1, $limit = 24) {
        $count = $this->pdo->prepare('SELECT COUNT(DISTINCT ol.id_product) FROM orders o JOIN customer c ON c.id_customer=o.id_customer JOIN orderline ol ON ol.id_order=o.id_order WHERE c.id_user=?');
        $count->execute([$userId]);
        $total = (int)$count->fetchColumn();
        $pages = max(1, (int)ceil($total / $limit));
        $page = min(max(1, $page), $pages);
        $query = $this->pdo->prepare('SELECT p.*, pl.nom_platforme, c.nom_category, owned.last_order
            FROM product p
            JOIN platforme pl ON pl.id_platforme=p.id_platforme
            JOIN category c ON c.id_category=p.id_category
            JOIN (SELECT ol.id_product, MAX(o.id_order) AS last_order FROM orders o
                JOIN customer customer ON customer.id_customer=o.id_customer
                JOIN orderline ol ON ol.id_order=o.id_order WHERE customer.id_user=? GROUP BY ol.id_product) owned
            ON owned.id_product=p.id_product
            ORDER BY owned.last_order DESC, p.id_product ASC LIMIT ? OFFSET ?');
        $query->bindValue(1, $userId, PDO::PARAM_INT);
        $query->bindValue(2, $limit, PDO::PARAM_INT);
        $query->bindValue(3, ($page - 1) * $limit, PDO::PARAM_INT);
        $query->execute();
        return ['products' => $query->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function resumeAchatsUtilisateur($userId) {
        $library = $this->bibliothequeUtilisateur($userId, 1, 4);
        $recent = $this->pdo->prepare('SELECT o.id_order,
                COALESCE(SUM(ol.qte * ol.prix_unitaire),0) AS total,
                COUNT(ol.id_product) AS games_count,
                (SELECT p.nom_product FROM orderline first_line JOIN product p ON p.id_product=first_line.id_product WHERE first_line.id_order=o.id_order ORDER BY first_line.id_product LIMIT 1) AS first_game,
                (SELECT p.img FROM orderline first_line JOIN product p ON p.id_product=first_line.id_product WHERE first_line.id_order=o.id_order ORDER BY first_line.id_product LIMIT 1) AS img
            FROM orders o JOIN customer c ON c.id_customer=o.id_customer
            LEFT JOIN orderline ol ON ol.id_order=o.id_order
            WHERE c.id_user=? GROUP BY o.id_order ORDER BY o.id_order DESC LIMIT 3');
        $recent->execute([$userId]);
        return ['nombre_jeux_achetes' => $library['total'], 'jeux_recents' => $library['products'], 'achats_recents' => $recent->fetchAll()];
    }

    public function find($id, $userId) {
        $query = $this->pdo->prepare('SELECT o.id_order, o.id_statut, o.created_at, s.libelle AS statut, c.nom_customer, u.email
            FROM orders o
            JOIN statut_commande s ON s.id_statut=o.id_statut
            JOIN customer c ON c.id_customer = o.id_customer
            JOIN user u ON u.id_user = c.id_user
            WHERE o.id_order = ?' . ($userId === null ? '' : ' AND c.id_user = ?'));
        $query->execute($userId === null ? [$id] : [$id, $userId]);
        $order = $query->fetch();
        if (!$order) return false;
        $lines = $this->pdo->prepare('SELECT p.id_product, p.nom_product, pl.nom_platforme, ol.qte, ol.prix_unitaire
            FROM orderline ol
            JOIN product p ON p.id_product = ol.id_product
            JOIN platforme pl ON pl.id_platforme = p.id_platforme
            WHERE ol.id_order = ? ORDER BY p.nom_product');
        $lines->execute([$id]);
        $order['lines'] = $lines->fetchAll();
        return $order;
    }
}
