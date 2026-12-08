<?php
class ProductRepository {
    private $pdo;
    private const SELECT = 'SELECT p.*, c.nom_category, pl.nom_platforme
        FROM product p
        JOIN category c ON c.id_category = p.id_category
        JOIN platforme pl ON pl.id_platforme = p.id_platforme';

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function categories() {
        return $this->pdo->query('SELECT * FROM category ORDER BY nom_category')->fetchAll();
    }

    public function findCategory($id) {
        $query = $this->pdo->prepare('SELECT * FROM category WHERE id_category = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function platforms() {
        return $this->pdo->query('SELECT * FROM platforme ORDER BY nom_platforme')->fetchAll();
    }

    public function findPlatform($id) {
        $query = $this->pdo->prepare('SELECT * FROM platforme WHERE id_platforme = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function random($limit) {
        $query = $this->pdo->prepare(self::SELECT . ' ORDER BY RANDOM() LIMIT ?');
        $query->bindValue(1, $limit, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll();
    }

    public function findMany(array $ids) {
        if (!$ids) return [];
        $query = $this->pdo->prepare(self::SELECT . ' WHERE p.id_product IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
        $query->execute(array_values($ids));
        return array_column($query->fetchAll(), null, 'id_product');
    }

    public function find($id) {
        $query = $this->pdo->prepare(self::SELECT . ' WHERE p.id_product = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    public function catalogue($search, $category, $platform, $page, $sort = 'name') {
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = 'p.nom_product LIKE ?';
            $params[] = '%' . $search . '%';
        }
        if ($category) {
            $where[] = 'p.id_category = ?';
            $params[] = $category;
        }
        if ($platform) {
            $where[] = 'p.id_platforme = ?';
            $params[] = $platform;
        }
        $sql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM product p' . $sql);
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $pages = max(1, (int)ceil($total / 21));
        $page = min(max(1, $page), $pages);
        $sortColumns = [
            'price_asc' => 'p.prix ASC, p.nom_product COLLATE NOCASE ASC',
            'price_desc' => 'p.prix DESC, p.nom_product COLLATE NOCASE ASC',
        ];
        $orderBy = $sortColumns[$sort] ?? 'p.nom_product COLLATE NOCASE';
        $query = $this->pdo->prepare(self::SELECT . $sql . ' ORDER BY ' . $orderBy . ' LIMIT 21 OFFSET ?');
        foreach ($params as $index => $value) {
            $query->bindValue($index + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $query->bindValue(count($params) + 1, ($page - 1) * 21, PDO::PARAM_INT);
        $query->execute();
        return ['products' => $query->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }
}
