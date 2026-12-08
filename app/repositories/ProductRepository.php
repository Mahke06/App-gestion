<?php
class ProductRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function lister(): array
    {
        $sql = "SELECT nom_product, img, prix
                FROM product
                ORDER BY nom_product ASC";

        return $this->pdo->query($sql)->fetchAll();
    }
}
