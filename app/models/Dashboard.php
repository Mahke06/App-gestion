<?php

class DashboardModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function summary($from, $until, $todayFrom, $tomorrow)
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) AS order_count,
            COALESCE(SUM(CASE WHEN s.libelle='En attente' THEN 1 ELSE 0 END),0) AS pending_count,
            COALESCE(SUM(CASE WHEN s.libelle='Payée' THEN
                COALESCE((SELECT SUM(ol.qte * ol.prix_unitaire) FROM orderline ol WHERE ol.id_order=o.id_order),0)
                ELSE 0 END),0) AS revenue,
            (SELECT COUNT(*) FROM orders overdue JOIN statut_commande overdue_status
                ON overdue_status.id_statut=overdue.id_statut WHERE overdue_status.libelle='En retard') AS overdue_count,
            (SELECT COUNT(*) FROM stock low_stock JOIN product low_product ON low_product.id_product=low_stock.id_product
                WHERE low_stock.quantite <= " . AlertModel::STOCK_BAS . " AND low_product.id_statut=1 AND low_product.deleted_at IS NULL) AS low_stock_count,
            (SELECT COUNT(*) FROM orders WHERE created_at >= ? AND created_at < ?) AS today_count
            FROM orders o JOIN statut_commande s ON s.id_statut=o.id_statut
            WHERE o.created_at >= ? AND o.created_at < ?");
        $query->execute([$todayFrom, $tomorrow, $from, $until]);

        return $query->fetch();
    }

    public function revenueByDay($from, $until)
    {
        $query = $this->pdo->prepare("SELECT DATE(o.created_at, '+3 hours') AS day,
            SUM(ol.qte * ol.prix_unitaire) AS revenue
            FROM orders o JOIN statut_commande s ON s.id_statut=o.id_statut
            JOIN orderline ol ON ol.id_order=o.id_order
            WHERE s.libelle='Payée' AND o.created_at >= ? AND o.created_at < ?
            GROUP BY DATE(o.created_at, '+3 hours') ORDER BY day");
        $query->execute([$from, $until]);

        return $query->fetchAll();
    }

    public function recentOrders($from, $until, $limit = 5)
    {
        $where = [];
        $params = [];

        if ($from !== null) {
            $where[] = 'o.created_at >= ?';
            $params[] = $from;
        }

        if ($until !== null) {
            $where[] = 'o.created_at < ?';
            $params[] = $until;
        }

        $whereSql = '';
        if ($where) {
            $whereSql = 'WHERE ' . implode(' AND ', $where);
        }

        $query = $this->pdo->prepare('SELECT o.id_order, c.nom_customer, o.created_at AS date_creation,
            s.libelle AS statut, CASE WHEN s.libelle=\'Annulée\' THEN 0 ELSE COALESCE(SUM(ol.qte * ol.prix_unitaire),0) END AS total
            FROM orders o JOIN customer c ON c.id_customer=o.id_customer
            JOIN statut_commande s ON s.id_statut=o.id_statut
            LEFT JOIN orderline ol ON ol.id_order=o.id_order
            ' . $whereSql . '
            GROUP BY o.id_order, c.nom_customer, o.created_at, s.libelle
            ORDER BY o.created_at DESC, o.id_order DESC LIMIT ?');

        foreach ($params as $index => $value) {
            $query->bindValue($index + 1, $value);
        }

        $query->bindValue(count($params) + 1, max(1, min(25, (int) $limit)), PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }

    public function recentActivity($from, $until, $limit = 5)
    {
        $where = [];
        $params = [];

        if ($from !== null) {
            $where[] = 'a.date_creation >= ?';
            $params[] = $from;
        }

        if ($until !== null) {
            $where[] = 'a.date_creation < ?';
            $params[] = $until;
        }

        $whereSql = '';
        if ($where) {
            $whereSql = 'WHERE ' . implode(' AND ', $where);
        }

        $query = $this->pdo->prepare('SELECT a.date_creation, a.activite, a.commentaire, u.nom_user
            FROM auditlog a JOIN user u ON u.id_user=a.id_user
            ' . $whereSql . '
            ORDER BY a.date_creation DESC, a.id_auditlog DESC LIMIT ?');

        foreach ($params as $index => $value) {
            $query->bindValue($index + 1, $value);
        }

        $query->bindValue(count($params) + 1, max(1, min(25, (int) $limit)), PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }
}
