<?php
class OrderRepository {
    private $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function listing($userId, $page) {
        $where = $userId === null ? '' : ' WHERE c.id_user = ?';
        $params = $userId === null ? [] : [$userId];
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM orders o JOIN customer c ON c.id_customer = o.id_customer' . $where);
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $pages = max(1, (int)ceil($total / 25));
        $page = min(max(1, $page), $pages);
        $query = $this->pdo->prepare('SELECT o.id_order, c.nom_customer,
                COALESCE(SUM(ol.qte), 0) AS articles,
                COALESCE(SUM(ol.qte * ol.prix_unitaire), 0) AS total
            FROM orders o
            JOIN customer c ON c.id_customer = o.id_customer
            LEFT JOIN orderline ol ON ol.id_order = o.id_order' . $where . '
            GROUP BY o.id_order, c.nom_customer
            ORDER BY o.id_order DESC LIMIT 25 OFFSET ?');
        foreach ($params as $index => $value) $query->bindValue($index + 1, $value, PDO::PARAM_INT);
        $query->bindValue(count($params) + 1, ($page - 1) * 25, PDO::PARAM_INT);
        $query->execute();
        return ['orders' => $query->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function find($id, $userId) {
        $query = $this->pdo->prepare('SELECT o.id_order, c.nom_customer, u.email
            FROM orders o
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
