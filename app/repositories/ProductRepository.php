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
            'name_asc' => 'p.nom_product COLLATE NOCASE ASC',
            'name_desc' => 'p.nom_product COLLATE NOCASE DESC',
            'price_asc' => 'p.prix ASC, p.nom_product COLLATE NOCASE ASC',
            'price_desc' => 'p.prix DESC, p.nom_product COLLATE NOCASE ASC',
        ];
        $orderBy = $sortColumns[$sort] ?? 'p.nom_product COLLATE NOCASE';
        $query = $this->pdo->prepare(self::SELECT . $sql . ' ORDER BY ' . $orderBy . ', p.id_product ASC LIMIT 21 OFFSET ?');
        foreach ($params as $index => $value) {
            $query->bindValue($index + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $query->bindValue(count($params) + 1, ($page - 1) * 21, PDO::PARAM_INT);
        $query->execute();
        return ['products' => $query->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function managementCategories() {
        return $this->pdo->query('SELECT c.*, COUNT(p.id_product) AS games_count
            FROM category c
            LEFT JOIN product p ON p.id_category = c.id_category
            GROUP BY c.id_category
            ORDER BY c.nom_category COLLATE NOCASE')->fetchAll();
    }

    public function managementPlatforms() {
        return $this->pdo->query('SELECT pl.*, COUNT(p.id_product) AS games_count
            FROM platforme pl
            LEFT JOIN product p ON p.id_platforme = pl.id_platforme
            GROUP BY pl.id_platforme
            ORDER BY pl.nom_platforme COLLATE NOCASE')->fetchAll();
    }

    public function categoryNameExists($name, $exceptId = null) {
        $sql = 'SELECT 1 FROM category WHERE nom_category = ? COLLATE NOCASE';
        $params = [$name];
        if ($exceptId !== null) {
            $sql .= ' AND id_category <> ?';
            $params[] = $exceptId;
        }
        $query = $this->pdo->prepare($sql . ' LIMIT 1');
        $query->execute($params);
        return (bool)$query->fetchColumn();
    }

    public function platformNameExists($name, $exceptId = null) {
        $sql = 'SELECT 1 FROM platforme WHERE nom_platforme = ? COLLATE NOCASE';
        $params = [$name];
        if ($exceptId !== null) {
            $sql .= ' AND id_platforme <> ?';
            $params[] = $exceptId;
        }
        $query = $this->pdo->prepare($sql . ' LIMIT 1');
        $query->execute($params);
        return (bool)$query->fetchColumn();
    }

    public function saveCategory($id, $name, int $actorId) {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $name, $actorId) {
            if ($this->categoryNameExists($name, $id)) throw new DomainException('Une catégorie porte déjà ce nom.');
            if ($id === null) {
                $query = $this->pdo->prepare('INSERT INTO category (nom_category) VALUES (?)');
                $query->execute([$name]);
                $id = (int)$this->pdo->lastInsertId();
                $audit->enregistrer(AuditLog::creation($actorId, 'la catégorie « ' . $name . ' » (#' . $id . ')'));
            } else {
                $before = $this->findCategory($id);
                if (!$before) throw new DomainException('Cette catégorie n’existe plus.');
                $query = $this->pdo->prepare('UPDATE category SET nom_category = ? WHERE id_category = ?');
                $query->execute([$name, $id]);
                $audit->enregistrer(AuditLog::modification($actorId, 'la catégorie #' . $id, $before['nom_category'] . ' → ' . $name));
            }
            return $id;
        });
    }

    public function savePlatform($id, $name, int $actorId) {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $name, $actorId) {
            if ($this->platformNameExists($name, $id)) throw new DomainException('Une plateforme porte déjà ce nom.');
            $before = $this->findPlatform($id);
            if (!$before) throw new DomainException('Cette plateforme n’existe plus.');
            $query = $this->pdo->prepare('UPDATE platforme SET nom_platforme = ? WHERE id_platforme = ?');
            $query->execute([$name, $id]);
            $audit->enregistrer(AuditLog::modification($actorId, 'la plateforme #' . $id, $before['nom_platforme'] . ' → ' . $name));
        });
    }

    public function saveProduct($id, $name, $categoryId, $image, $description, $price, $platformId, int $actorId) {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $name, $categoryId, $image, $description, $price, $platformId, $actorId) {
            $before = $id !== null ? $this->find($id) : null;
            if ($id !== null && !$before) throw new DomainException('Ce jeu n’existe plus.');
            if ($id === null) {
                $query = $this->pdo->prepare('INSERT INTO product (nom_product, id_category, img, description_product, prix, id_platforme) VALUES (?, ?, ?, ?, ?, ?)');
                $query->execute([$name, $categoryId, $image, $description, $price, $platformId]);
                $id = (int)$this->pdo->lastInsertId();
                $audit->enregistrer(AuditLog::creation($actorId, 'le jeu « ' . $name . ' » (#' . $id . ')', 'Prix : ' . $price . ' Ar ; catégorie #' . $categoryId . ' ; plateforme #' . $platformId));
            } else {
                $query = $this->pdo->prepare('UPDATE product SET nom_product=?, id_category=?, img=?, description_product=?, prix=?, id_platforme=? WHERE id_product=?');
                $query->execute([$name, $categoryId, $image, $description, $price, $platformId, $id]);
                $details = 'Nom : ' . $before['nom_product'] . ' → ' . $name
                    . ' ; prix : ' . $before['prix'] . ' → ' . $price . ' Ar'
                    . ' ; catégorie : #' . $before['id_category'] . ' → #' . $categoryId
                    . ' ; plateforme : #' . $before['id_platforme'] . ' → #' . $platformId;
                if ($before['description_product'] !== $description) $details .= ' ; description modifiée';
                if ($before['img'] !== $image) $details .= ' ; image modifiée';
                $audit->enregistrer(AuditLog::modification($actorId, 'le jeu #' . $id, $details));
            }
            return $id;
        });
    }

    public function deleteProduct($id, int $actorId, ?string $comment = null) {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $product = $this->find($id);
            if (!$product) throw new DomainException('Ce jeu n’existe plus.');
            $query = $this->pdo->prepare('SELECT 1 FROM orderline WHERE id_product = ? LIMIT 1');
            $query->execute([$id]);
            if ($query->fetchColumn()) throw new DomainException('Ce jeu ne peut pas être supprimé définitivement : il figure dans une ou plusieurs commandes.');
            $delete = $this->pdo->prepare('DELETE FROM product WHERE id_product = ?');
            $delete->execute([$id]);
            $audit->enregistrer(AuditLog::suppression($actorId, 'le jeu « ' . $product['nom_product'] . ' » (#' . $id . ')', $comment));
            return $product['img'] ?? null;
        });
    }

    public function deleteCategory($id, int $actorId, ?string $comment = null) {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $category = $this->findCategory($id);
            if (!$category) throw new DomainException('Cette catégorie n’existe plus.');
            $query = $this->pdo->prepare('SELECT 1 FROM product WHERE id_category = ? LIMIT 1');
            $query->execute([$id]);
            if ($query->fetchColumn()) throw new DomainException('Cette catégorie ne peut pas être supprimée définitivement : des jeux lui sont associés.');
            $delete = $this->pdo->prepare('DELETE FROM category WHERE id_category = ?');
            $delete->execute([$id]);
            if (!$delete->rowCount()) throw new DomainException('Cette catégorie n’a pas pu être supprimée.');
            $audit->enregistrer(AuditLog::suppression($actorId, 'la catégorie « ' . $category['nom_category'] . ' » (#' . $id . ')', $comment));
        });
    }
}
