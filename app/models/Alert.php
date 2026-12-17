<?php

class AlertModel
{
    public const STOCK_BAS = 5;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function stockBas(): array
    {
        $query = $this->pdo->prepare('SELECT p.id_product, p.nom_product, s.quantite
            FROM stock s
            JOIN product p ON p.id_product = s.id_product
            WHERE s.quantite <= ?
              AND p.id_statut = 1
              AND p.deleted_at IS NULL
            ORDER BY s.quantite, p.nom_product COLLATE NOCASE');
        $query->execute([self::STOCK_BAS]);

        return $query->fetchAll();
    }

    public function commandesEnRetard(): array
    {
        return $this->pdo->query("SELECT o.id_order, o.created_at, c.nom_customer,
                COALESCE(SUM(ol.qte * ol.prix_unitaire), 0) AS total
            FROM orders o
            JOIN statut_commande s ON s.id_statut = o.id_statut
            JOIN customer c ON c.id_customer = o.id_customer
            LEFT JOIN orderline ol ON ol.id_order = o.id_order
            WHERE s.libelle = 'En retard'
            GROUP BY o.id_order, o.created_at, c.nom_customer
            ORDER BY o.statut_updated_at, o.id_order")->fetchAll();
    }
}
