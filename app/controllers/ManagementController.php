<?php

class ManagementController
{
    public static function index()
    {
        try {
            $counts = Flight::db()->query('SELECT
                (SELECT COUNT(*) FROM product WHERE id_statut=1 AND deleted_at IS NULL) AS games,
                (SELECT COUNT(*) FROM category WHERE id_statut=1 AND deleted_at IS NULL) AS categories,
                (SELECT COUNT(*) FROM platforme WHERE id_statut=1 AND deleted_at IS NULL) AS platforms,
                (SELECT COUNT(*) FROM customer WHERE id_statut=1 AND deleted_at IS NULL) AS customers')->fetch();

            $resources = [
                [
                    'label' => 'Jeux',
                    'url' => '/gestion/jeux',
                    'count' => $counts['games'],
                ],
                [
                    'label' => 'Catégories',
                    'url' => '/gestion/categories',
                    'count' => $counts['categories'],
                ],
                [
                    'label' => 'Plateformes',
                    'url' => '/gestion/platformes',
                    'count' => $counts['platforms'],
                ],
                [
                    'label' => 'Clients',
                    'url' => '/customers',
                    'count' => $counts['customers'],
                ],
            ];

            if (Flight::get('auth.user')['role'] === 'Admin') {
                $resources[] = [
                    'label' => 'Comptes utilisateurs',
                    'url' => '/gestion/comptes',
                    'count' => (int) Flight::db()->query('SELECT COUNT(*) FROM user WHERE id_statut=1 AND deleted_at IS NULL')->fetchColumn(),
                ];

                $resources[] = [
                    'label' => 'Journal des actions',
                    'url' => '/admin/journal',
                    'count' => (int) Flight::db()->query('SELECT COUNT(*) FROM auditlog')->fetchColumn(),
                ];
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

    private static function error($status, $title, $message)
    {
        Helper::error($status, $title, $message);
    }

    private static function actorId()
    {
        return (int) Flight::get('auth.user')['id_user'];
    }

    private static function run($action)
    {
        Flight::response()->header('Cache-Control', 'no-store');

        try {
            $action(new ProductModel(Flight::db()));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Gestion indisponible', 'Réessayez dans quelques instants.');
        } catch (Exception $e) {
            error_log($e->getMessage());

            $status = 409;
            $title = 'Modification impossible';
            $message = $e->getMessage();

            if (str_starts_with($message, 'Impossible de ') || str_starts_with($message, 'Une erreur')) {
                $status = 500;
                $title = 'Opération impossible';
                $message = 'Une erreur est survenue pendant l’enregistrement.';
            }

            self::error($status, $title, $message);
        }
    }

    public static function games()
    {
        self::run(function ($repo) {
            $input = Flight::request()->query->getData();

            $search = mb_substr(Helper::text($input['q'] ?? ''), 0, 100);
            $categoryId = Helper::id($input['category'] ?? null);
            $platformId = Helper::id($input['platform'] ?? null);
            $page = Helper::id($input['page'] ?? 1);
            if (!$page) {
                $page = 1;
            }

            $result = $repo->catalogue($search, $categoryId, $platformId, $page);

            Flight::render('product/gestion/gestion_product', array_merge($result, [
                'title' => 'Gestion des jeux',
                'search' => $search,
                'categoryId' => $categoryId,
                'platformId' => $platformId,
                'categories' => $repo->categories(),
                'platforms' => $repo->platforms(),
                'notice' => Helper::flash('management_notice'),
            ]));
        });
    }

    public static function newGame()
    {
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

    public static function editGame($id)
    {
        self::run(function ($repo) use ($id) {
            $id = Helper::id($id);
            $product = false;

            if ($id) {
                $product = $repo->find($id);
            }

            if (!$product) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }

            self::afficherGameForm($repo, $product);
        });
    }

    private static function afficherGameForm($repo, array $product, array $errors = [], $status = 200)
    {
        Flight::response()->status($status);

        $title = 'Ajouter un jeu';
        if (isset($product['id_product'])) {
            $title = 'Modifier le jeu';
        }

        Flight::render('product/gestion/ajout:product', [
            'title' => $title,
            'product' => $product,
            'categories' => $repo->categories(),
            'platforms' => $repo->platforms(),
            'errors' => $errors,
        ]);
    }

    public static function createGame()
    {
        self::saveGame(null);
    }

    public static function updateGame($id)
    {
        self::saveGame($id);
    }

    private static function saveGame($id)
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $isUpdate = $id !== null;
            if ($isUpdate) {
                $id = Helper::id($id);
            } else {
                $id = null;
            }

            if ($isUpdate && !$id) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }

            $existing = null;
            if ($id === null) {
                $existing = null;
            } else {
                $existing = $repo->find($id);
            }

            if ($id !== null && !$existing) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }

            $input = Flight::request()->data->getData();

            $name = Helper::text($input['nom_product'] ?? '');
            $price = Helper::text($input['prix'] ?? '');
            $description = Helper::text($input['description_product'] ?? '');
            $categoryId = Helper::id($input['id_category'] ?? null);
            $platformId = Helper::id($input['id_platforme'] ?? null);

            $errors = [];

            $stockInput = $input['stock'] ?? null;
            if ($isUpdate) {
                $stockInput = $input['stock_ajout'] ?? null;
            }

            $stock = $stockInput;
            try {
                $stock = StockModel::validerQuantite($stockInput);
            } catch (Exception $e) {
                $errors['stock'] = $e->getMessage();
            }

            if (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
                $errors['nom_product'] = 'Le nom doit contenir entre 2 et 150 caractères.';
            }

            $numericPrice = NAN;
            if (is_numeric($price)) {
                $numericPrice = (float) $price;
            }

            $priceHasBadDecimals = false;
            if (is_finite($numericPrice)) {
                $priceHasBadDecimals = abs(($numericPrice * 100) - round($numericPrice * 100)) > 0.0000001;
            }

            if (!is_finite($numericPrice) || $numericPrice <= 0 || $priceHasBadDecimals) {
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
            $extension = null;
            if (is_array($file)) {
                $extension = self::uploadedImageExtension($file, $errors);
            }

            $productStock = '';
            if ($isUpdate) {
                $productStock = $existing['stock'];
            } else {
                if (is_scalar($stock)) {
                    $productStock = (string) $stock;
                }
            }

            $stockAjout = '';
            if ($isUpdate && is_scalar($stock)) {
                $stockAjout = (string) $stock;
            }

            $categoryValue = '';
            if ($categoryId) {
                $categoryValue = $categoryId;
            }

            $platformValue = '';
            if ($platformId) {
                $platformValue = $platformId;
            }

            $product = [
                'id_product' => $id,
                'nom_product' => $name,
                'id_category' => $categoryValue,
                'id_platforme' => $platformValue,
                'prix' => $price,
                'stock' => $productStock,
                'stock_ajout' => $stockAjout,
                'description_product' => $description,
                'img' => null,
            ];

            if ($existing) {
                $product['img'] = $existing['img'];
            }

            if ($errors) {
                self::afficherGameForm($repo, $product, $errors, 422);
                return;
            }

            $storedImage = null;
            if ($extension !== null) {
                $storedImage = self::storeUploadedImage($file, $extension);
            }

            $image = null;
            if ($storedImage !== null) {
                $image = $storedImage;
            } elseif ($existing) {
                $image = $existing['img'];
            }

            try {
                $repo->saveProduct(
                    $id,
                    $name,
                    $categoryId,
                    $image,
                    $description,
                    (float) $price,
                    $platformId,
                    self::actorId(),
                    $stock
                );
            } catch (Exception $e) {
                if ($storedImage !== null) {
                    self::removeStoredImage($storedImage);
                }

                throw $e;
            }

            if ($id === null) {
                $_SESSION['management_notice'] = 'Jeu ajouté au catalogue.';
            } else {
                $_SESSION['management_notice'] = 'Jeu modifié.';
            }

            Flight::redirect('/gestion/jeux', 303);
        });
    }

    private static function uploadedImageExtension(array $file, array &$errors)
    {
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

        $invalidFile = false;
        if (!is_string($temporaryFile) || !is_uploaded_file($temporaryFile)) {
            $invalidFile = true;
        }
        if (!$size || $size > 5 * 1024 * 1024) {
            $invalidFile = true;
        }

        if ($invalidFile) {
            $errors['img'] = 'Choisissez une image valide de 5 Mo maximum.';
            return null;
        }

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $fileInfo->file($temporaryFile);

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_string($mime) || !isset($extensions[$mime])) {
            $errors['img'] = 'Utilisez une image au format JPG, PNG ou WebP.';
            return null;
        }

        return $extensions[$mime];
    }

    private static function storeUploadedImage(array $file, $extension)
    {
        $directory = __DIR__ . '/../../public/images/products';

        if (!is_dir($directory)) {
            $created = mkdir($directory, 0755, true);
            if (!$created && !is_dir($directory)) {
                throw new Exception('Impossible de créer le dossier des images de produits.');
            }
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $directory . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception('Impossible d’enregistrer l’image du produit.');
        }

        return $filename;
    }

    private static function removeStoredImage($image)
    {
        if (!is_string($image)) {
            return;
        }

        if (basename($image) !== $image) {
            return;
        }

        $path = __DIR__ . '/../../public/images/products/' . $image;

        if (!is_file($path)) {
            return;
        }

        if (!unlink($path)) {
            error_log('Impossible de supprimer une image produit temporaire: ' . $path);
        }
    }

    public static function categories()
    {
        self::run(function ($repo) {
            self::afficherCategories($repo);
        });
    }

    private static function afficherCategories($repo, $editingCategory = null, $name = '', array $errors = [], $status = 200)
    {
        Flight::response()->status($status);

        Flight::render('categorie/gestion/gestion_categorie', [
            'title' => 'Gestion des catégories',
            'categories' => $repo->managementCategories(),
            'editingCategory' => $editingCategory,
            'categoryName' => $name,
            'errors' => $errors,
            'notice' => Helper::flash('management_notice'),
        ]);
    }

    public static function editCategory($id)
    {
        self::run(function ($repo) use ($id) {
            $id = Helper::id($id);

            $category = false;
            if ($id) {
                $category = $repo->findCategory($id);
            }

            if (!$category) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie n’existe pas.');
                return;
            }

            self::afficherCategories($repo, $category, $category['nom_category']);
        });
    }

    public static function createCategory()
    {
        self::saveCategory(null);
    }

    public static function updateCategory($id)
    {
        self::saveCategory($id);
    }

    private static function saveCategory($id)
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $isUpdate = $id !== null;

            if ($isUpdate) {
                $id = Helper::id($id);
            } else {
                $id = null;
            }

            $category = null;
            if ($isUpdate && $id) {
                $category = $repo->findCategory($id);
            }

            if ($isUpdate && !$category) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();
            $name = Helper::text($input['nom_category'] ?? '');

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

            $repo->saveCategory($id, $name, self::actorId());

            if ($isUpdate) {
                $_SESSION['management_notice'] = 'Catégorie modifiée.';
            } else {
                $_SESSION['management_notice'] = 'Catégorie ajoutée.';
            }

            Flight::redirect('/gestion/categories', 303);
        });
    }

    public static function platforms()
    {
        self::run(function ($repo) {
            self::afficherPlatforms($repo);
        });
    }

    private static function afficherPlatforms($repo, $editingPlatform = null, $name = '', array $errors = [], $status = 200)
    {
        Flight::response()->status($status);

        Flight::render('platforme/gestion/gestion_platforne', [
            'title' => 'Gestion des plateformes',
            'platforms' => $repo->managementPlatforms(),
            'editingPlatform' => $editingPlatform,
            'platformName' => $name,
            'errors' => $errors,
            'notice' => Helper::flash('management_notice'),
        ]);
    }

    public static function editPlatform($id)
    {
        self::run(function ($repo) use ($id) {
            $id = Helper::id($id);

            $platform = false;
            if ($id) {
                $platform = $repo->findPlatform($id);
            }

            if (!$platform) {
                self::error(404, 'Plateforme introuvable', 'Cette plateforme n’existe pas.');
                return;
            }

            self::afficherPlatforms($repo, $platform, $platform['nom_platforme']);
        });
    }

    public static function createPlatform()
    {
        self::savePlatform(null);
    }

    public static function updatePlatform($id)
    {
        self::savePlatform($id);
    }

    private static function savePlatform($id)
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $isUpdate = $id !== null;

            if ($isUpdate) {
                $id = Helper::id($id);
            } else {
                $id = null;
            }

            $platform = null;
            if ($id) {
                $platform = $repo->findPlatform($id);
            }

            if ($isUpdate && !$platform) {
                self::error(404, 'Plateforme introuvable', 'Cette plateforme n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();
            $name = Helper::text($input['nom_platforme'] ?? '');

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

            $repo->savePlatform($id, $name, self::actorId());

            if ($isUpdate) {
                $_SESSION['management_notice'] = 'Plateforme modifiée.';
            } else {
                $_SESSION['management_notice'] = 'Plateforme ajoutée.';
            }

            Flight::redirect('/gestion/platformes', 303);
        });
    }

    public static function deleteGame($id)
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $id = Helper::id($id);

            if (!$id) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }

            $input = Flight::request()->data->getData();

            if (($input['confirm'] ?? null) !== '1') {
                self::error(400, 'Suppression refusée', 'Confirmez la suppression du jeu.');
                return;
            }

            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);

            $repo->deleteProduct($id, self::actorId(), $comment);

            $_SESSION['management_notice'] = 'Jeu supprimé.';
            Flight::redirect('/gestion/jeux', 303);
        });
    }

    public static function deleteCategory($id)
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $id = Helper::id($id);

            if (!$id) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();

            if (($input['confirm'] ?? null) !== '1') {
                self::error(400, 'Suppression refusée', 'Confirmez la suppression de la catégorie.');
                return;
            }

            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);

            $repo->deleteCategory($id, self::actorId(), $comment);

            $_SESSION['management_notice'] = 'Catégorie supprimée.';
            Flight::redirect('/gestion/categories', 303);
        });
    }

    public static function deletePlatform($id)
    {
        self::run(function ($repo) use ($id) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $id = Helper::id($id);

            if (!$id) {
                self::error(404, 'Plateforme introuvable', 'Cette plateforme n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();

            if (($input['confirm'] ?? null) !== '1') {
                self::error(400, 'Suppression refusée', 'Confirmez la suppression de la plateforme.');
                return;
            }

            $comment = AuditLog::validerCommentaire($input['commentaire'] ?? null);

            $repo->deletePlatform($id, self::actorId(), $comment);

            $_SESSION['management_notice'] = 'Plateforme supprimée.';
            Flight::redirect('/gestion/platformes', 303);
        });
    }
}
