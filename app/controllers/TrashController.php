<?php

class TrashController
{
    private static function run(callable $action): void
    {
        try {
            $action(new TrashModel(Flight::db()));
        } catch (Exception $e) {
            if ($e instanceof PDOException) {
                error_log($e->getMessage());
                Helper::error(503, 'Corbeille indisponible', 'Action non enregistrée. Réessayez.');
                return;
            }

            Helper::error(409, 'Action impossible', $e->getMessage());
        }
    }

    public static function index(): void
    {
        self::run(function ($repo) {
            $user = Flight::get('auth.user');
            $isAdmin = false;
            if ($user['role'] === 'Admin') {
                $isAdmin = true;
            }

            $allItems = $repo->listing($isAdmin);
            $tabs = [
                'jeux' => ['label' => 'Jeux', 'types' => ['jeu']],
                'categories' => ['label' => 'Catégories', 'types' => ['categorie']],
                'plateformes' => ['label' => 'Plateformes', 'types' => ['plateforme']],
                'clients' => ['label' => 'Clients', 'types' => ['client']],
            ];

            if ($isAdmin) {
                $tabs['utilisateurs'] = ['label' => 'Utilisateurs', 'types' => ['compte']];
            }

            $query = Flight::request()->query->getData();
            $activeTab = 'jeux';
            if (is_string($query['onglet'] ?? null)) {
                $activeTab = $query['onglet'];
            }

            if (!isset($tabs[$activeTab])) {
                $activeTab = 'jeux';
            }

            $counts = [];
            foreach ($tabs as $key => $tab) {
                $counts[$key] = count(array_filter($allItems, static function ($item) use ($tab) {
                    return in_array($item['type'], $tab['types'], true);
                }));
            }

            $items = array_values(array_filter($allItems, static function ($item) use ($tabs, $activeTab) {
                return in_array($item['type'], $tabs[$activeTab]['types'], true);
            }));

            $noticeType = Helper::flash('trash_notice_type');
            if (!$noticeType) {
                $noticeType = 'success';
            }

            Flight::render('trash', [
                'title' => 'Corbeille',
                'items' => $items,
                'tabs' => $tabs,
                'counts' => $counts,
                'activeTab' => $activeTab,
                'isAdmin' => $isAdmin,
                'notice' => Helper::flash('trash_notice'),
                'noticeType' => $noticeType,
            ]);
        });
    }

    public static function restore(string $type, string $id): void
    {
        self::change($type, $id, false);
    }

    public static function deletePermanently(string $type, string $id): void
    {
        self::change($type, $id, true);
    }

    public static function empty(): void
    {
        self::run(function ($repo) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') {
                Helper::error(422, 'Confirmation requise', 'Confirmez le vidage de la corbeille.');
                return;
            }

            $result = $repo->emptyAll((int) Flight::get('auth.user')['id_user']);

            if ($result['retained'] > 0) {
                $_SESSION['trash_notice'] = $result['deleted'] . ' élément(s) supprimé(s). ' . $result['retained'] . ' conservé(s), car lié(s) à des données historiques.';
                $_SESSION['trash_notice_type'] = 'warning';
            } else {
                $_SESSION['trash_notice'] = 'Corbeille vidée.';
                $_SESSION['trash_notice_type'] = 'success';
            }

            Flight::redirect('/corbeille', 303);
        });
    }

    private static function change(string $type, string $id, bool $permanent): void
    {
        self::run(function ($repo) use ($type, $id, $permanent) {
            if (!Helper::csrfOk('Formulaire expiré', 'Rechargez la page avant de réessayer.')) {
                return;
            }

            $id = Helper::id($id);
            if (!$id) {
                Helper::error(404, 'Élément introuvable', 'Cet élément n’existe pas.');
                return;
            }

            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') {
                Helper::error(422, 'Confirmation requise', 'Confirmez cette action.');
                return;
            }

            $actorId = (int) Flight::get('auth.user')['id_user'];

            if ($permanent) {
                $repo->deleteDefinitively($type, $id, $actorId);
            } else {
                $repo->restore($type, $id, $actorId);
            }

            if ($permanent) {
                $_SESSION['trash_notice'] = 'Élément supprimé définitivement.';
            } else {
                $_SESSION['trash_notice'] = 'Élément restauré.';
            }

            $_SESSION['trash_notice_type'] = 'success';

            $tabs = [
                'jeu' => 'jeux',
                'categorie' => 'categories',
                'plateforme' => 'plateformes',
                'client' => 'clients',
                'compte' => 'utilisateurs',
            ];

            $tab = 'jeux';
            if (isset($tabs[$type])) {
                $tab = $tabs[$type];
            }

            Flight::redirect('/corbeille?onglet=' . $tab, 303);
        });
    }
}
