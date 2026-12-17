<?php

class ProductModel
{
    private $pdo;

    private const SELECT = 'SELECT p.*, c.nom_category, pl.nom_platforme, COALESCE(st.quantite, 0) AS stock
        FROM product p
        JOIN category c ON c.id_category = p.id_category
        JOIN platforme pl ON pl.id_platforme = p.id_platforme
        LEFT JOIN stock st ON st.id_product = p.id_product';

    private const ACTIVE = 'p.id_statut = 1 AND p.deleted_at IS NULL AND c.id_statut = 1 AND c.deleted_at IS NULL AND pl.id_statut = 1 AND pl.deleted_at IS NULL';

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function categories()
    {
        return $this->pdo->query('SELECT * FROM category WHERE id_statut = 1 AND deleted_at IS NULL ORDER BY nom_category')->fetchAll();
    }

    public function findCategory($id)
    {
        $query = $this->pdo->prepare('SELECT * FROM category WHERE id_category = ? AND id_statut = 1 AND deleted_at IS NULL');
        $query->execute([$id]);

        $category = $query->fetch();

        if ($category) {
            return $category;
        }

        return null;
    }

    public function platforms()
    {
        return $this->pdo->query('SELECT * FROM platforme WHERE id_statut = 1 AND deleted_at IS NULL ORDER BY nom_platforme')->fetchAll();
    }

    public function findPlatform($id)
    {
        $query = $this->pdo->prepare('SELECT * FROM platforme WHERE id_platforme = ? AND id_statut = 1 AND deleted_at IS NULL');
        $query->execute([$id]);

        $platform = $query->fetch();

        if ($platform) {
            return $platform;
        }

        return null;
    }

    public function random($limit)
    {
        $query = $this->pdo->prepare(self::SELECT . ' WHERE ' . self::ACTIVE . ' ORDER BY RANDOM() LIMIT ?');
        $query->bindValue(1, $limit, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }

    public function findMany(array $ids)
    {
        if (!$ids) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = $this->pdo->prepare(self::SELECT . ' WHERE ' . self::ACTIVE . ' AND p.id_product IN (' . $placeholders . ')');
        $query->execute(array_values($ids));

        return array_column($query->fetchAll(), null, 'id_product');
    }

    public function find($id)
    {
        $query = $this->pdo->prepare(self::SELECT . ' WHERE ' . self::ACTIVE . ' AND p.id_product = ?');
        $query->execute([$id]);

        return $query->fetch();
    }

    public function findPurchased($id, $userId)
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE p.id_product = ? AND EXISTS (
            SELECT 1
            FROM orderline ol
            JOIN orders o ON o.id_order = ol.id_order
            JOIN customer customer ON customer.id_customer = o.id_customer
            JOIN statut_commande s ON s.id_statut = o.id_statut
            WHERE ol.id_product = p.id_product
              AND customer.id_user = ?
              AND s.libelle = 'Payée')");
        $query->execute([$id, $userId]);

        return $query->fetch();
    }

    public function catalogue($search, $category, $platform, $page, $sort = 'name')
    {
        $where = [self::ACTIVE];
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

        $sql = '';
        if ($where) {
            $sql = ' WHERE ' . implode(' AND ', $where);
        }

        $count = $this->pdo->prepare('SELECT COUNT(*)
            FROM product p
            JOIN category c ON c.id_category = p.id_category
            JOIN platforme pl ON pl.id_platforme = p.id_platforme' . $sql);
        $count->execute($params);

        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / 21));
        $page = min(max(1, $page), $pages);

        $sortColumns = [
            'name_asc' => 'p.nom_product COLLATE NOCASE ASC',
            'name_desc' => 'p.nom_product COLLATE NOCASE DESC',
            'price_asc' => 'p.prix ASC, p.nom_product COLLATE NOCASE ASC',
            'price_desc' => 'p.prix DESC, p.nom_product COLLATE NOCASE ASC',
        ];

        $orderBy = 'p.nom_product COLLATE NOCASE';
        if (isset($sortColumns[$sort])) {
            $orderBy = $sortColumns[$sort];
        }

        $query = $this->pdo->prepare(self::SELECT . $sql . ' ORDER BY ' . $orderBy . ', p.id_product ASC LIMIT 21 OFFSET ?');

        foreach ($params as $index => $value) {
            $paramType = PDO::PARAM_STR;
            if (is_int($value)) {
                $paramType = PDO::PARAM_INT;
            }

            $query->bindValue($index + 1, $value, $paramType);
        }

        $query->bindValue(count($params) + 1, ($page - 1) * 21, PDO::PARAM_INT);
        $query->execute();

        return [
            'products' => $query->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    public function managementCategories()
    {
        return $this->pdo->query('SELECT c.*, COUNT(p.id_product) AS games_count
            FROM category c
            LEFT JOIN product p ON p.id_category = c.id_category AND p.id_statut = 1 AND p.deleted_at IS NULL
            WHERE c.id_statut = 1 AND c.deleted_at IS NULL
            GROUP BY c.id_category
            ORDER BY c.nom_category COLLATE NOCASE')->fetchAll();
    }

    public function managementPlatforms()
    {
        return $this->pdo->query('SELECT pl.*, COUNT(p.id_product) AS games_count
            FROM platforme pl
            LEFT JOIN product p ON p.id_platforme = pl.id_platforme AND p.id_statut = 1 AND p.deleted_at IS NULL
            WHERE pl.id_statut = 1 AND pl.deleted_at IS NULL
            GROUP BY pl.id_platforme
            ORDER BY pl.nom_platforme COLLATE NOCASE')->fetchAll();
    }

    public function categoryNameExists($name, $exceptId = null)
    {
        $sql = 'SELECT 1 FROM category WHERE nom_category = ? COLLATE NOCASE AND id_statut = 1 AND deleted_at IS NULL';
        $params = [$name];

        if ($exceptId !== null) {
            $sql .= ' AND id_category <> ?';
            $params[] = $exceptId;
        }

        $query = $this->pdo->prepare($sql . ' LIMIT 1');
        $query->execute($params);

        if ($query->fetchColumn()) {
            return true;
        }

        return false;
    }

    public function platformNameExists($name, $exceptId = null)
    {
        $sql = 'SELECT 1 FROM platforme WHERE nom_platforme = ? COLLATE NOCASE AND id_statut = 1 AND deleted_at IS NULL';
        $params = [$name];

        if ($exceptId !== null) {
            $sql .= ' AND id_platforme <> ?';
            $params[] = $exceptId;
        }

        $query = $this->pdo->prepare($sql . ' LIMIT 1');
        $query->execute($params);

        if ($query->fetchColumn()) {
            return true;
        }

        return false;
    }

    public function saveCategory($id, $name, int $actorId)
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $name, $actorId) {
            if ($this->categoryNameExists($name, $id)) {
                throw new Exception('Une catégorie porte déjà ce nom.');
            }

            if ($id === null) {
                $query = $this->pdo->prepare('INSERT INTO category (nom_category) VALUES (?)');
                $query->execute([$name]);

                $id = (int) $this->pdo->lastInsertId();
                $audit->enregistrer(AuditLog::creation($actorId, 'la catégorie « ' . $name . ' » (#' . $id . ')'));

                return $id;
            }

            $before = $this->findCategory($id);
            if (!$before) {
                throw new Exception('Cette catégorie n’existe plus.');
            }

            $query = $this->pdo->prepare('UPDATE category SET nom_category = ? WHERE id_category = ?');
            $query->execute([$name, $id]);

            $audit->enregistrer(AuditLog::modification(
                $actorId,
                'la catégorie #' . $id,
                $before['nom_category'] . ' → ' . $name
            ));

            return $id;
        });
    }

    public function savePlatform($id, $name, int $actorId)
    {
        $name = trim($name);

        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            throw new Exception('Le nom doit contenir entre 2 et 100 caractères.');
        }

        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $name, $actorId) {
            if ($this->platformNameExists($name, $id)) {
                throw new Exception('Une plateforme porte déjà ce nom.');
            }

            if ($id === null) {
                $query = $this->pdo->prepare('INSERT INTO platforme(nom_platforme) VALUES (?)');
                $query->execute([$name]);

                $id = (int) $this->pdo->lastInsertId();
                $audit->enregistrer(AuditLog::creation($actorId, 'la plateforme « ' . $name . ' » (#' . $id . ')'));

                return $id;
            }

            $before = $this->findPlatform($id);
            if (!$before) {
                throw new Exception('Cette plateforme n’existe plus.');
            }

            $query = $this->pdo->prepare('UPDATE platforme SET nom_platforme = ? WHERE id_platforme = ?');
            $query->execute([$name, $id]);

            $audit->enregistrer(AuditLog::modification(
                $actorId,
                'la plateforme #' . $id,
                $before['nom_platforme'] . ' → ' . $name
            ));

            return $id;
        });
    }

    // À la création : stock initial. À la modification : quantité à ajouter.
    public function saveProduct($id, $name, $categoryId, $image, $description, $price, $platformId, int $actorId, $stock)
    {
        $stock = StockModel::validerQuantite($stock);

        $priceValue = NAN;
        if (is_numeric($price)) {
            $priceValue = (float) $price;
        }

        $priceIsInvalid = false;
        if (!is_finite($priceValue)) {
            $priceIsInvalid = true;
        } elseif ($priceValue <= 0) {
            $priceIsInvalid = true;
        } elseif (abs(($priceValue * 100) - round($priceValue * 100)) > 0.0000001) {
            $priceIsInvalid = true;
        }

        if ($priceIsInvalid) {
            throw new Exception('Saisissez un prix positif avec deux décimales maximum.');
        }

        $price = $priceValue;

        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $name, $categoryId, $image, $description, $price, $platformId, $actorId, $stock) {
            if (!$this->findCategory($categoryId) || !$this->findPlatform($platformId)) {
                throw new Exception('Choisissez une catégorie et une plateforme disponibles.');
            }

            $before = null;
            if ($id !== null) {
                $before = $this->find($id);
            }

            if ($id !== null && !$before) {
                throw new Exception('Ce jeu n’existe plus.');
            }

            $currentStock = 0;
            if ($before) {
                $currentStock = (int) $before['stock'];
            }

            $newStock = $currentStock + $stock;

            if ($newStock > StockModel::MAX) {
                throw new Exception('La quantité ajoutée dépasse la limite de stock.');
            }

            if ($id === null) {
                $query = $this->pdo->prepare('INSERT INTO product (nom_product, id_category, img, description_product, prix, id_platforme) VALUES (?, ?, ?, ?, ?, ?)');
                $query->execute([$name, $categoryId, $image, $description, $price, $platformId]);

                $id = (int) $this->pdo->lastInsertId();

                $audit->enregistrer(AuditLog::creation(
                    $actorId,
                    'le jeu « ' . $name . ' » (#' . $id . ')',
                    'Prix : ' . $price . ' Ar ; stock : ' . $stock . ' ; catégorie #' . $categoryId . ' ; plateforme #' . $platformId
                ));
            } else {
                $query = $this->pdo->prepare('UPDATE product SET nom_product = ?, id_category = ?, img = ?, description_product = ?, prix = ?, id_platforme = ? WHERE id_product = ?');
                $query->execute([$name, $categoryId, $image, $description, $price, $platformId, $id]);

                $details = 'Nom : ' . $before['nom_product'] . ' → ' . $name
                    . ' ; prix : ' . $before['prix'] . ' → ' . $price . ' Ar'
                    . ' ; catégorie : #' . $before['id_category'] . ' → #' . $categoryId
                    . ' ; plateforme : #' . $before['id_platforme'] . ' → #' . $platformId;

                if ($before['description_product'] !== $description) {
                    $details .= ' ; description modifiée';
                }

                if ($before['img'] !== $image) {
                    $details .= ' ; image modifiée';
                }

                if ($stock > 0) {
                    $details .= ' ; stock : ' . $before['stock'] . ' → ' . $newStock . ' (ajout de ' . $stock . ')';
                }

                $audit->enregistrer(AuditLog::modification($actorId, 'le jeu #' . $id, $details));
            }

            $query = $this->pdo->prepare('INSERT INTO stock(id_product, quantite) VALUES (?, ?)
                ON CONFLICT(id_product) DO UPDATE SET quantite = stock.quantite + excluded.quantite
                WHERE stock.quantite <= ' . StockModel::MAX . ' - excluded.quantite');
            $query->execute([$id, $stock]);

            if ($query->rowCount() !== 1) {
                throw new Exception('La quantité ajoutée dépasse la limite de stock.');
            }

            return $id;
        });
    }

    public function deleteProduct($id, int $actorId, ?string $comment = null)
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $product = $this->find($id);

            if (!$product) {
                throw new Exception('Ce jeu n’existe plus.');
            }

            $reference = $this->pdo->prepare('SELECT 1 FROM orderline WHERE id_product = ? LIMIT 1');
            $reference->execute([$id]);

            if ($reference->fetchColumn()) {
                throw new Exception('Ce jeu ne peut pas être supprimé car une commande en dépend.');
            }

            $delete = $this->pdo->prepare('UPDATE product SET deleted_at = CURRENT_TIMESTAMP, id_statut = 2 WHERE id_product = ? AND id_statut = 1 AND deleted_at IS NULL');
            $delete->execute([$id]);

            if ($delete->rowCount() !== 1) {
                throw new Exception('Ce jeu est déjà supprimé.');
            }

            $audit->enregistrer(AuditLog::suppression(
                $actorId,
                'le jeu « ' . $product['nom_product'] . ' » (#' . $id . ')',
                $comment
            ));
        });
    }

    public function deleteCategory($id, int $actorId, ?string $comment = null)
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $category = $this->findCategory($id);

            if (!$category) {
                throw new Exception('Cette catégorie n’existe plus.');
            }

            $query = $this->pdo->prepare('SELECT 1 FROM product WHERE id_category = ? LIMIT 1');
            $query->execute([$id]);

            if ($query->fetchColumn()) {
                throw new Exception('Cette catégorie ne peut pas être supprimée car des jeux en dépendent.');
            }

            $delete = $this->pdo->prepare('UPDATE category SET deleted_at = CURRENT_TIMESTAMP, id_statut = 2 WHERE id_category = ? AND id_statut = 1 AND deleted_at IS NULL');
            $delete->execute([$id]);

            if (!$delete->rowCount()) {
                throw new Exception('Cette catégorie n’a pas pu être supprimée.');
            }

            $audit->enregistrer(AuditLog::suppression(
                $actorId,
                'la catégorie « ' . $category['nom_category'] . ' » (#' . $id . ')',
                $comment
            ));
        });
    }

    public function deletePlatform($id, int $actorId, ?string $comment = null)
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $platform = $this->findPlatform($id);

            if (!$platform) {
                throw new Exception('Cette plateforme n’existe plus.');
            }

            $query = $this->pdo->prepare('SELECT 1 FROM product WHERE id_platforme = ? LIMIT 1');
            $query->execute([$id]);

            if ($query->fetchColumn()) {
                throw new Exception('Cette plateforme ne peut pas être supprimée car des jeux en dépendent.');
            }

            $delete = $this->pdo->prepare('UPDATE platforme SET deleted_at = CURRENT_TIMESTAMP, id_statut = 2 WHERE id_platforme = ? AND id_statut = 1 AND deleted_at IS NULL');
            $delete->execute([$id]);

            if ($delete->rowCount() !== 1) {
                throw new Exception('Cette plateforme est déjà supprimée.');
            }

            $audit->enregistrer(AuditLog::suppression(
                $actorId,
                'la plateforme « ' . $platform['nom_platforme'] . ' » (#' . $id . ')',
                $comment
            ));
        });
    }
}
