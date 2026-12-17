<?php

class ProductController
{
    private const HOME_REFRESH_INTERVAL = 10;

    private static function repository()
    {
        return new ProductModel(Flight::db());
    }

    private static function error($status, $title, $message)
    {
        Flight::response()->status($status);
        Flight::render('error', compact('title', 'message'));
    }

    public static function home()
    {
        Flight::response()->header('Cache-Control', 'no-store');

        try {
            $repo = self::repository();
            $cached = $_SESSION['home_games'] ?? null;

            if ($cached && $cached['views'] < self::HOME_REFRESH_INTERVAL && $cached['selection'] && $cached['products']) {
                $ids = array_unique(array_merge($cached['selection'], $cached['products']));
                $available = $repo->findMany($ids);

                if (count($available) === count($ids)) {
                    // Seuls les identifiants sont gardés : les prix et informations restent à jour.
                    $selection = array_map(function ($id) use ($available) {
                        return $available[$id];
                    }, $cached['selection']);

                    $products = array_map(function ($id) use ($available) {
                        return $available[$id];
                    }, $cached['products']);
                } else {
                    $cached = null;
                }
            } else {
                $cached = null;
            }

            if (!$cached) {
                $selection = $repo->random(7);
                $products = $repo->random(14);

                $cached = [
                    'selection' => array_column($selection, 'id_product'),
                    'products' => array_column($products, 'id_product'),
                    'views' => 0,
                ];
            }

            $categories = $repo->categories();
            $cached['views']++;
            $_SESSION['home_games'] = $cached;

            Flight::render('home', [
                'catalogue' => false,
                'selection' => $selection,
                'products' => $products,
                'categories' => $categories,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Catalogue indisponible', 'Réessayez dans quelques instants.');
        }
    }

    public static function catalogue()
    {
        $input = Flight::request()->query->getData();

        $search = '';
        if (is_string($input['q'] ?? null)) {
            $search = mb_substr(trim($input['q']), 0, 100);
        }

        $category = filter_var($input['category'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$category) {
            $category = null;
        }

        $platform = filter_var($input['platform'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$platform) {
            $platform = null;
        }

        $page = filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$page) {
            $page = 1;
        }

        $sort = 'name_asc';
        if (is_string($input['sort'] ?? null)) {
            $sort = $input['sort'];
        }

        if (!in_array($sort, ['name_asc', 'name_desc', 'price_asc', 'price_desc'], true)) {
            $sort = 'name_asc';
        }

        try {
            $repo = self::repository();
            $result = $repo->catalogue($search, $category, $platform, $page, $sort);

            Flight::render('home', array_merge($result, [
                'catalogue' => true,
                'categories' => $repo->categories(),
                'platforms' => $repo->platforms(),
                'search' => $search,
                'sort' => $sort,
                'category' => $category,
                'platform' => $platform,
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Catalogue indisponible', 'Réessayez dans quelques instants.');
        }
    }

    public static function categories()
    {
        try {
            Flight::render('categorie/categorie', [
                'title' => 'Catégories',
                'categories' => self::repository()->categories(),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Catégories indisponibles', 'Réessayez dans quelques instants.');
        }
    }

    public static function category($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$id) {
            self::error(404, 'Catégorie introuvable', 'Cette catégorie ne figure pas dans le catalogue.');
            return;
        }

        $input = Flight::request()->query->getData();

        $search = '';
        if (is_string($input['q'] ?? null)) {
            $search = mb_substr(trim($input['q']), 0, 100);
        }

        $sort = 'price_asc';
        if (is_string($input['sort'] ?? null)) {
            $sort = $input['sort'];
        }

        if (!in_array($sort, ['price_asc', 'price_desc'], true)) {
            $sort = 'price_asc';
        }

        $page = filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$page) {
            $page = 1;
        }

        try {
            $repo = self::repository();
            $category = $repo->findCategory($id);

            if (!$category) {
                self::error(404, 'Catégorie introuvable', 'Cette catégorie ne figure pas dans le catalogue.');
                return;
            }

            $result = $repo->catalogue($search, $id, null, $page, $sort);

            Flight::render('categorie/liste_filtre', array_merge($result, [
                'title' => $category['nom_category'],
                'category' => $category,
                'search' => $search,
                'sort' => $sort,
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Jeux indisponibles', 'Réessayez dans quelques instants.');
        }
    }

    public static function platforms()
    {
        try {
            Flight::render('platforme/platforme', [
                'title' => 'Plateformes',
                'platforms' => self::repository()->platforms(),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Plateformes indisponibles', 'Réessayez dans quelques instants.');
        }
    }

    public static function platform($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$id) {
            self::error(404, 'Plateforme introuvable', 'Cette plateforme ne figure pas dans le catalogue.');
            return;
        }

        $input = Flight::request()->query->getData();

        $search = '';
        if (is_string($input['q'] ?? null)) {
            $search = mb_substr(trim($input['q']), 0, 100);
        }

        $sort = 'price_asc';
        if (is_string($input['sort'] ?? null)) {
            $sort = $input['sort'];
        }

        if (!in_array($sort, ['price_asc', 'price_desc'], true)) {
            $sort = 'price_asc';
        }

        $page = filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$page) {
            $page = 1;
        }

        try {
            $repo = self::repository();
            $platform = $repo->findPlatform($id);

            if (!$platform) {
                self::error(404, 'Plateforme introuvable', 'Cette plateforme ne figure pas dans le catalogue.');
                return;
            }

            $result = $repo->catalogue($search, null, $id, $page, $sort);

            Flight::render('platforme/list_filtre', array_merge($result, [
                'title' => $platform['nom_platforme'],
                'platform' => $platform,
                'search' => $search,
                'sort' => $sort,
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Jeux indisponibles', 'Réessayez dans quelques instants.');
        }
    }

    public static function show($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$id) {
            self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
            return;
        }

        try {
            $product = self::repository()->find($id);
            $unavailable = false;

            if (!$product) {
                $unavailable = true;
            }

            $viewerId = filter_var(
                $_SESSION['user']['id_user'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if (!$product && $viewerId) {
                $product = self::repository()->findPurchased($id, $viewerId);
            }

            if (!$product) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }

            Flight::render('product', compact('product', 'unavailable'));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Jeu indisponible', 'Réessayez dans quelques instants.');
        }
    }
}
