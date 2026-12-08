<?php
class ProductController {
    private static function repository() {
        return new ProductRepository(Flight::db());
    }

    private static function error($status, $title, $message) {
        Flight::response()->status($status);
        Flight::render('error', compact('title', 'message'));
    }

    public static function home() {
        try {
            $repo = self::repository();
            Flight::render('home', [
                'catalogue' => false,
                'selection' => $repo->random(7),
                'products' => $repo->random(14),
                'categories' => $repo->categories(),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Catalogue indisponible', 'Réessayez dans quelques instants.');
        }
    }

    public static function catalogue() {
        $input = Flight::request()->query->getData();
        $search = is_string($input['q'] ?? null) ? mb_substr(trim($input['q']), 0, 100) : '';
        $category = filter_var($input['category'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
        $platform = filter_var($input['platform'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
        $page = filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        try {
            $repo = self::repository();
            $result = $repo->catalogue($search, $category, $platform, $page);
            Flight::render('home', array_merge($result, [
                'catalogue' => true,
                'categories' => $repo->categories(),
                'platforms' => $repo->platforms(),
                'search' => $search,
                'category' => $category,
                'platform' => $platform,
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Catalogue indisponible', 'Réessayez dans quelques instants.');
        }
    }

    public static function show($id) {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
            return;
        }
        try {
            $product = self::repository()->find($id);
            if (!$product) {
                self::error(404, 'Jeu introuvable', 'Ce jeu ne figure pas dans le catalogue.');
                return;
            }
            $product['description_html'] = ProductPresentation::description($product['description_product']);
            Flight::render('product', compact('product'));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            self::error(503, 'Jeu indisponible', 'Réessayez dans quelques instants.');
        }
    }
}
