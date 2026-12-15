<?php
class ManagementController {
    public static function index() {
        try {
            $counts = Flight::db()->query('SELECT
                (SELECT COUNT(*) FROM product WHERE id_statut=1 AND deleted_at IS NULL) AS games,
                (SELECT COUNT(*) FROM category WHERE id_statut=1 AND deleted_at IS NULL) AS categories,
                (SELECT COUNT(*) FROM platforme WHERE id_statut=1 AND deleted_at IS NULL) AS platforms,
                (SELECT COUNT(*) FROM customer WHERE id_statut=1 AND deleted_at IS NULL) AS customers')->fetch();
            $resources = [
                    ['label' => 'Jeux', 'url' => '/gestion/jeux', 'count' => $counts['games']],
                    ['label' => 'Catégories', 'url' => '/gestion/categories', 'count' => $counts['categories']],
                    ['label' => 'Plateformes', 'url' => '/gestion/platformes', 'count' => $counts['platforms']],
                    ['label' => 'Clients', 'url' => '/customers', 'count' => $counts['customers']],
            ];
            if (Flight::get('auth.user')['role'] === 'Admin') {
                $resources[] = ['label' => 'Comptes utilisateurs', 'url' => '/gestion/comptes', 'count' => (int)Flight::db()->query('SELECT COUNT(*) FROM user WHERE id_statut=1 AND deleted_at IS NULL')->fetchColumn()];
                $resources[] = ['label' => 'Journal des actions', 'url' => '/admin/journal', 'count' => (int)Flight::db()->query('SELECT COUNT(*) FROM auditlog')->fetchColumn()];
            }
            Flight::render('management', [
                'title' => 'Gestion des ressources',
                'resources' => $resources,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Gestion indisponible', 'Réessayez dans quelques instants.');
        }
    }

    private static function error($status, $title, $message) {
        OutilsCrud::afficherErreur($status, $title, $message);
    }

    private static function run($action) {
        Flight::response()->header('Cache-Control', 'no-store');
        $id = filter_var($_SESSION['user']['id_user'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            Flight::redirect('/login');
            return;
        }

        try {
            $users = new UserRepository(Flight::db());
            $user = $users->findById($id);
            if (!$user) {
                unset($_SESSION['user']);
                Flight::redirect('/login');
                return;
            }
            $_SESSION['user'] = $user;
            if (!in_array($user['role'], ['Gestionnaire', 'Admin'], true)) {
                self::error(403, 'Accès refusé', 'Ce compte ne peut pas gérer le catalogue.');
                return;
            }
            $products = new ProductRepository(Flight::db());
            $action($products);
        } catch (DomainException $e) {
            self::error(409, 'Modification impossible', $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Gestion indisponible', 'Réessayez dans quelques instants.');
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            self::error(500, 'Opération impossible', 'Une erreur est survenue pendant l’enregistrement.');
        }
    }

    public static function games() {
        self::run(function ($repo) {
            $input = Flight::request()->query->getData();
            $search = mb_substr(OutilsCrud::texte($input['q'] ?? ''), 0, 100);
            $categoryId = OutilsCrud::entierPositif($input['category'] ?? null);
            $platformId = OutilsCrud::entierPositif($input['platform'] ?? null);
            $page = OutilsCrud::entierPositif($input['page'] ?? 1) ?: 1;
            $result = $repo->catalogue($search, $categoryId, $platformId, $page);
            Flight::render('product/gestion/gestion_product', array_merge($result, [
                'title' => 'Gestion des jeux',
                'search' => $search,
                'categoryId' => $categoryId,
                'platformId' => $platformId,
                'categories' => $repo->categories(),
                'platforms' => $repo->platforms(),
                'notice' => OutilsCrud::recupererNotification('management_notice'),
            ]));
        });
    }

    public static function newGame() {
        self::run(function ($repo) {
            self::afficherGameForm($repo, [
                'nom_product' => '',
                'id_category' => '',
                'id_platforme' => '',
                'prix' => '',
                'stock' => 0,
                'description_product' => '',
                'img' => null,
            ]);
        });
    }

    public static function editGame($id) {
        self::run(function ($repo) use ($id) {
            $id = OutilsCrud::entierPositif($id);
            $product = $id ? $repo->find($id) : false;
            if (!$product) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }
            self::afficherGameForm($repo, $product);
        });
    }

    private static function afficherGameForm($repo, array $product, array $errors = [], $status = 200) {
        Flight::response()->status($status);
        Flight::render('product/gestion/ajout:product', [
            'title' => isset($product['id_product']) ? 'Modifier le jeu' : 'Ajouter un jeu',
            'product' => $product,
            'categories' => $repo->categories(),
            'platforms' => $repo->platforms(),
            'errors' => $errors,
        ]);
    }

    public static function createGame() {
        self::saveGame(null);
    }

    public static function updateGame($id) {
        self::saveGame($id);
    }

    private static function saveGame($id) {
        self::run(function ($repo) use ($id) {
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }
            $isUpdate = $id !== null;
            $id = $isUpdate ? OutilsCrud::entierPositif($id) : null;
            if ($isUpdate && !$id) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }
            $existing = $id === null ? null : $repo->find($id);
            if ($id !== null && !$existing) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }

            $input = Flight::request()->data->getData();
            $name = OutilsCrud::texte($input['nom_product'] ?? '');
            $price = OutilsCrud::texte($input['prix'] ?? '');
            $description = OutilsCrud::texte($input['description_product'] ?? '');
            $categoryId = OutilsCrud::entierPositif($input['id_category'] ?? null);
            $platformId = OutilsCrud::entierPositif($input['id_platforme'] ?? null);
            $errors = [];
            $stock = $input[$isUpdate ? 'stock_ajout' : 'stock'] ?? null;
            try {
                $stock = StockRepository::validerQuantite($stock);
            } catch (DomainException $e) {
                $errors['stock'] = $e->getMessage();
            }
            if (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
                $errors['nom_product'] = 'Le nom doit contenir entre 2 et 150 caractères.';
            }
            $numericPrice = is_numeric($price) ? (float)$price : NAN;
            if (!is_finite($numericPrice) || $numericPrice <= 0 || abs(($numericPrice * 100) - round($numericPrice * 100)) > 0.0000001) {
                $errors['prix'] = 'Saisissez un prix positif avec deux décimales maximum.';
            }
            if (!$categoryId || !$repo->findCategory($categoryId)) {
                $errors['id_category'] = 'Choisissez une catégorie existante.';
            }
            if (!$platformId || !$repo->findPlatform($platformId)) {
                $errors['id_platforme'] = 'Choisissez une plateforme existante.';
            }
            if (mb_strlen($description) > 2000) {
                $errors['description_product'] = 'La description ne peut pas dépasser 2 000 caractères.';
            }

            $file = $_FILES['img'] ?? null;
            $extension = is_array($file) ? self::uploadedImageExtension($file, $errors) : null;
            $product = [
                'id_product' => $id,
                'nom_product' => $name,
                'id_category' => $categoryId ?: '',
                'id_platforme' => $platformId ?: '',
                'prix' => $price,
                'stock' => $isUpdate ? $existing['stock'] : (is_scalar($stock) ? (string)$stock : ''),
                'stock_ajout' => $isUpdate && is_scalar($stock) ? (string)$stock : '',
                'description_product' => $description,
                'img' => $existing['img'] ?? null,
            ];
            if ($errors) {
                self::afficherGameForm($repo, $product, $errors, 422);
                return;
            }

            $storedImage = $extension === null ? null : self::storeUploadedImage($file, $extension);
            $image = $storedImage ?? ($existing ? $existing['img'] : null);
            try {
                $repo->saveProduct($id, $name, $categoryId, $image, $description, (float)$price, $platformId, (int)$_SESSION['user']['id_user'], $stock);
            } catch (DomainException | PDOException $e) {
                if ($storedImage !== null) {
                    self::removeStoredImage($storedImage);
                }
                throw $e;
            }
            $_SESSION['management_notice'] = $id === null ? 'Jeu ajouté au catalogue.' : 'Jeu modifié.';
            Flight::redirect('/gestion/jeux', 303);
        });
    }

    private static function uploadedImageExtension(array $file, array &$errors) {
        $error = filter_var($file['error'] ?? UPLOAD_ERR_NO_FILE, FILTER_VALIDATE_INT);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($error !== UPLOAD_ERR_OK) {
            $errors['img'] = 'Le téléversement de l’image a échoué.';
            return null;
        }
        $temporaryFile = $file['tmp_name'] ?? '';
        $size = filter_var($file['size'] ?? null, FILTER_VALIDATE_INT);
        if (!is_string($temporaryFile) || !is_uploaded_file($temporaryFile) || !$size || $size > 5 * 1024 * 1024) {
            $errors['img'] = 'Choisissez une image valide de 5 Mo maximum.';
            return null;
        }
        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $fileInfo->file($temporaryFile);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!is_string($mime) || !isset($extensions[$mime])) {
            $errors['img'] = 'Utilisez une image au format JPG, PNG ou WebP.';
            return null;
        }
        return $extensions[$mime];
    }

    private static function storeUploadedImage(array $file, $extension) {
        $directory = __DIR__ . '/../../public/images/products';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Impossible de créer le dossier des images de produits.');
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            throw new RuntimeException('Impossible d’enregistrer l’image du produit.');
        }
        return $filename;
    }

    private static function removeStoredImage($image) {
        if (!is_string($image) || basename($image) !== $image) return;
        $path = __DIR__ . '/../../public/images/products/' . $image;
        if (is_file($path) && !unlink($path)) {
            error_log('Impossible de supprimer une image produit temporaire: ' . $path);
        }
    }

    public static function categories() {
        self::run(function ($repo) {
            self::afficherCategories($repo);
        });
    }

    private static function afficherCategories($repo, $editingCategory = null, $name = '', array $errors = [], $status = 200) {
        Flight::response()->status($status);
        Flight::render('categorie/gestion/gestion_categorie', [
            'title' => 'Gestion des catégories',
            'categories' => $repo->managementCategories(),
            'editingCategory' => $editingCategory,
            'categoryName' => $name,
            'errors' => $errors,
            'notice' => OutilsCrud::recupererNotification('management_notice'),
        ]);
    }

    public static function editCategory($id) {
        self::run(function ($repo) use ($id) {
            $id = OutilsCrud::entierPositif($id);
            $category = $id ? $repo->findCategory($id) : false;
            if (!$category) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie n’existe pas.');
                return;
            }
            self::afficherCategories($repo, $category, $category['nom_category']);
        });
    }

    public static function createCategory() {
        self::saveCategory(null);
    }

    public static function updateCategory($id) {
        self::saveCategory($id);
    }

    private static function saveCategory($id) {
        self::run(function ($repo) use ($id) {
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }
            $isUpdate = $id !== null;
            $id = $isUpdate ? OutilsCrud::entierPositif($id) : null;
            $category = $isUpdate && $id ? $repo->findCategory($id) : null;
            if ($isUpdate && !$category) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie n’existe pas.');
                return;
            }
            $input = Flight::request()->data->getData();
            $name = OutilsCrud::texte($input['nom_category'] ?? '');
            $errors = [];
            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
                $errors['nom_category'] = 'Le nom doit contenir entre 2 et 100 caractères.';
            } elseif ($repo->categoryNameExists($name, $id)) {
                $errors['nom_category'] = 'Une catégorie porte déjà ce nom.';
            }
            if ($errors) {
                self::afficherCategories($repo, $category, $name, $errors, 422);
                return;
            }
            $repo->saveCategory($id, $name, (int)$_SESSION['user']['id_user']);
            $_SESSION['management_notice'] = $isUpdate ? 'Catégorie modifiée.' : 'Catégorie ajoutée.';
            Flight::redirect('/gestion/categories', 303);
        });
    }

    public static function platforms() {
        self::run(function ($repo) {
            self::afficherPlatforms($repo);
        });
    }

    private static function afficherPlatforms($repo, $editingPlatform = null, $name = '', array $errors = [], $status = 200) {
        Flight::response()->status($status);
        Flight::render('platforme/gestion/gestion_platforne', [
            'title' => 'Gestion des plateformes',
            'platforms' => $repo->managementPlatforms(),
            'editingPlatform' => $editingPlatform,
            'platformName' => $name,
            'errors' => $errors,
            'notice' => OutilsCrud::recupererNotification('management_notice'),
        ]);
    }

    public static function editPlatform($id) {
        self::run(function ($repo) use ($id) {
            $id = OutilsCrud::entierPositif($id);
            $platform = $id ? $repo->findPlatform($id) : false;
            if (!$platform) {
                self::error(404, 'Plateforme introuvable', 'Cette plateforme n’existe pas.');
                return;
            }
            self::afficherPlatforms($repo, $platform, $platform['nom_platforme']);
        });
    }

    public static function createPlatform() { self::savePlatform(null); }

    public static function updatePlatform($id) { self::savePlatform($id); }

    private static function savePlatform($id) {
        self::run(function ($repo) use ($id) {
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }
            $isUpdate = $id !== null;
            $id = $isUpdate ? OutilsCrud::entierPositif($id) : null;
            $platform = $id ? $repo->findPlatform($id) : null;
            if ($isUpdate && !$platform) {
                self::error(404, 'Plateforme introuvable', 'Cette plateforme n’existe pas.');
                return;
            }
            $input = Flight::request()->data->getData();
            $name = OutilsCrud::texte($input['nom_platforme'] ?? '');
            $errors = [];
            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
                $errors['nom_platforme'] = 'Le nom doit contenir entre 2 et 100 caractères.';
            } elseif ($repo->platformNameExists($name, $id)) {
                $errors['nom_platforme'] = 'Une plateforme porte déjà ce nom.';
            }
            if ($errors) {
                self::afficherPlatforms($repo, $platform, $name, $errors, 422);
                return;
            }
            $repo->savePlatform($id, $name, (int)$_SESSION['user']['id_user']);
            $_SESSION['management_notice'] = $isUpdate ? 'Plateforme modifiée.' : 'Plateforme ajoutée.';
            Flight::redirect('/gestion/platformes', 303);
        });
    }

    public static function deleteGame($id) {
        self::run(function ($repo) use ($id) {
            $user = $_SESSION['user'];
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }
            $id = OutilsCrud::entierPositif($id);
            if (!$id) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') { self::error(400, 'Suppression refusée', 'Confirmez la suppression du jeu.'); return; }
            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);
            $repo->deleteProduct($id, (int)$user['id_user'], $comment);
            $_SESSION['management_notice'] = 'Jeu supprimé.';
            Flight::redirect('/gestion/jeux', 303);
        });
    }

    public static function deleteCategory($id) {
        self::run(function ($repo) use ($id) {
            $user = $_SESSION['user'];
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }
            $id = OutilsCrud::entierPositif($id);
            if (!$id) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie n’existe pas.');
                return;
            }
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') { self::error(400, 'Suppression refusée', 'Confirmez la suppression de la catégorie.'); return; }
            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);
            $repo->deleteCategory($id, (int)$user['id_user'], $comment);
            $_SESSION['management_notice'] = 'Catégorie supprimée.';
            Flight::redirect('/gestion/categories', 303);
        });
    }

    public static function deletePlatform($id) {
        self::run(function ($repo) use ($id) {
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) return;
            $id = OutilsCrud::entierPositif($id);
            if (!$id) { self::error(404, 'Plateforme introuvable', 'Cette plateforme n’existe pas.'); return; }
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') { self::error(400, 'Suppression refusée', 'Confirmez la suppression de la plateforme.'); return; }
            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);
            $repo->deletePlatform($id, (int)$_SESSION['user']['id_user'], $comment);
            $_SESSION['management_notice'] = 'Plateforme supprimée.';
            Flight::redirect('/gestion/platformes', 303);
        });
    }
}
