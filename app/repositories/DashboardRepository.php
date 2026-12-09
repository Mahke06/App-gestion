<?php
class DashboardRepository {
    private $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function summary() {
        return $this->pdo->query('SELECT
            (SELECT COUNT(*) FROM orders) AS order_count,
            COALESCE((SELECT SUM(ol.qte * ol.prix_unitaire) FROM orderline ol), 0) AS revenue,
            (SELECT COUNT(*) FROM product) AS product_count,
            (SELECT COUNT(*) FROM customer) AS customer_count')->fetch();
    }

    public function revenueByDay() {
        $query = $this->pdo->query("WITH paid_orders AS (
                SELECT o.id_order, MAX(a.date_creation) AS paid_at
                FROM orders o
                JOIN auditlog a ON a.activite = 'Paiement simulé'
                    AND a.commentaire = 'Commande #' || o.id_order
                GROUP BY o.id_order
            )
            SELECT DATE(paid_orders.paid_at) AS day,
                SUM(ol.qte * ol.prix_unitaire) AS revenue
            FROM paid_orders
            JOIN orderline ol ON ol.id_order = paid_orders.id_order
            WHERE DATE(paid_orders.paid_at) BETWEEN DATE('now', '-6 days') AND DATE('now')
            GROUP BY DATE(paid_orders.paid_at)
            ORDER BY DATE(paid_orders.paid_at)");
        return $query->fetchAll();
    }

    public function recentOrders() {
        $query = $this->pdo->query("SELECT o.id_order, c.nom_customer,
                COALESCE((SELECT MAX(a.date_creation) FROM auditlog a
                    WHERE a.activite = 'Paiement simulé'
                    AND a.commentaire = 'Commande #' || o.id_order), '') AS date_creation,
                COALESCE(SUM(ol.qte * ol.prix_unitaire), 0) AS total
            FROM orders o
            JOIN customer c ON c.id_customer = o.id_customer
            LEFT JOIN orderline ol ON ol.id_order = o.id_order
            GROUP BY o.id_order, c.nom_customer
            ORDER BY o.id_order DESC
            LIMIT 5");
        return $query->fetchAll();
    }

    public function recentActivity() {
        $query = $this->pdo->query('SELECT a.date_creation, a.activite, a.commentaire, u.nom_user
            FROM auditlog a
            JOIN user u ON u.id_user = a.id_user
            ORDER BY a.id_auditlog DESC
            LIMIT 5');
        return $query->fetchAll();
    }
}
