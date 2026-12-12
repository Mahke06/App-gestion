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
            Flight::render('trash', [
                'title' => 'Corbeille',
                'items' => $repo->listing($user['role'] === 'Admin'),
                'isAdmin' => $user['role'] === 'Admin',
                'notice' => OutilsCrud::recupererNotification('trash_notice'),
            ]);
        });
    }

    public static function restore(string $type, string $id): void {
        self::change($type, $id, false);
    }

    public static function deletePermanently(string $type, string $id): void {
        self::change($type, $id, true);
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
            Flight::redirect('/corbeille', 303);
        });
    }
}
