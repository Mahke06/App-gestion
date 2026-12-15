<?php
class TrashController {
    private static function run(callable $action): void {
        try {
            $action(new TrashRepository(Flight::db()));
        } catch (DomainException $e) {
            OutilsCrud::afficherErreur(409, 'Action impossible', $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Corbeille indisponible', 'Action non enregistrée. Réessayez.');
        }
    }

    public static function index(): void {
        self::run(function ($repo) {
            $user = Flight::get('auth.user');
            $isAdmin = $user['role'] === 'Admin';
            $allItems = $repo->listing($isAdmin);
            $tabs = [
                'jeux' => ['label' => 'Jeux', 'types' => ['jeu']],
                'categories' => ['label' => 'Catégories', 'types' => ['categorie']],
                'plateformes' => ['label' => 'Plateformes', 'types' => ['plateforme']],
                'clients' => ['label' => 'Clients', 'types' => ['client']],
            ];
            if ($isAdmin) $tabs['utilisateurs'] = ['label' => 'Utilisateurs', 'types' => ['compte']];
            $query = Flight::request()->query->getData();
            $activeTab = is_string($query['onglet'] ?? null) ? $query['onglet'] : 'jeux';
            if (!isset($tabs[$activeTab])) $activeTab = 'jeux';
            $counts = [];
            foreach ($tabs as $key => $tab) {
                $counts[$key] = count(array_filter($allItems, static fn($item) => in_array($item['type'], $tab['types'], true)));
            }
            $items = array_values(array_filter($allItems, static fn($item) => in_array($item['type'], $tabs[$activeTab]['types'], true)));
            Flight::render('trash', [
                'title' => 'Corbeille',
                'items' => $items,
                'tabs' => $tabs,
                'counts' => $counts,
                'activeTab' => $activeTab,
                'isAdmin' => $isAdmin,
                'notice' => OutilsCrud::recupererNotification('trash_notice'),
                'noticeType' => OutilsCrud::recupererNotification('trash_notice_type') ?: 'success',
            ]);
        });
    }

    public static function restore(string $type, string $id): void {
        self::change($type, $id, false);
    }

    public static function deletePermanently(string $type, string $id): void {
        self::change($type, $id, true);
    }

    public static function empty(): void {
        self::run(function ($repo) {
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) return;
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') {
                OutilsCrud::afficherErreur(422, 'Confirmation requise', 'Confirmez le vidage de la corbeille.');
                return;
            }
            $result = $repo->viderCorbeille((int)Flight::get('auth.user')['id_user']);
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

    private static function change(string $type, string $id, bool $permanent): void {
        self::run(function ($repo) use ($type, $id, $permanent) {
            if (!OutilsCrud::verifierJetonCsrf('Formulaire expiré', 'Rechargez la page avant de réessayer.')) return;
            $id = OutilsCrud::entierPositif($id);
            if (!$id) {
                OutilsCrud::afficherErreur(404, 'Élément introuvable', 'Cet élément n’existe pas.');
                return;
            }
            $input = Flight::request()->data->getData();
            if (($input['confirm'] ?? null) !== '1') {
                OutilsCrud::afficherErreur(422, 'Confirmation requise', 'Confirmez cette action.');
                return;
            }

            $actorId = (int)Flight::get('auth.user')['id_user'];
            if ($permanent) $repo->supprimerDefinitivement($type, $id, $actorId);
            else $repo->restaurer($type, $id, $actorId);

            $_SESSION['trash_notice'] = $permanent ? 'Élément supprimé définitivement.' : 'Élément restauré.';
            $_SESSION['trash_notice_type'] = 'success';
            $tab = ['jeu' => 'jeux', 'categorie' => 'categories', 'plateforme' => 'plateformes', 'client' => 'clients', 'compte' => 'utilisateurs'][$type] ?? 'jeux';
            Flight::redirect('/corbeille?onglet=' . $tab, 303);
        });
    }
}
