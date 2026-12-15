<?php
class AuditLogController {
    private static function date($value, DateTimeZone $timezone) {
        if (!is_string($value) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) return false;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);
        return $date && $date->format('Y-m-d') === $value ? $date : false;
    }

    public static function index(): void {
        try {
            $repo = new AuditLogRepository(Flight::db());
            $authors = $repo->authors();
            $input = Flight::request()->query->getData();
            $timezone = new DateTimeZone('Indian/Antananarivo');
            $utc = new DateTimeZone('UTC');
            $errors = [];
            $dates = ['start' => false, 'end' => false];
            foreach ($dates as $key => $_) {
                if (($input[$key] ?? '') === '') continue;
                $dates[$key] = self::date($input[$key], $timezone);
                if (!$dates[$key]) $errors[] = 'Choisissez des dates valides.';
            }
            if ($dates['start'] && $dates['end'] && $dates['start'] > $dates['end']) $errors[] = 'La date de début doit être avant la date de fin.';
            $action = $input['action'] ?? '';
            if (!is_string($action) || ($action !== '' && !isset(AuditLogRepository::ACTIONS[$action]))) {
                $errors[] = 'Choisissez une action de la liste.';
                $action = '';
            }
            $author = null;
            if (($input['author'] ?? '') !== '') {
                $author = OutilsCrud::entierPositif($input['author']);
                if (!$author || !in_array($author, array_map('intval', array_column($authors, 'id_user')), true)) $errors[] = 'Choisissez un auteur de la liste.';
            }
            $filters = [
                'start' => $dates['start'] ? $dates['start']->format('Y-m-d') : '',
                'end' => $dates['end'] ? $dates['end']->format('Y-m-d') : '',
                'action' => $action, 'author' => $author,
            ];
            if ($errors) {
                Flight::response()->status(422);
                $result = ['activities' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
            } else {
                $result = $repo->listing([
                    'from' => $dates['start'] ? $dates['start']->setTimezone($utc)->format('Y-m-d H:i:s') : null,
                    'until' => $dates['end'] ? $dates['end']->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s') : null,
                    'action' => $action, 'author' => $author,
                ], OutilsCrud::entierPositif($input['page'] ?? 1) ?: 1);
            }
            Flight::render('admin/journal', array_merge($result, [
                'title' => 'Journal des actions', 'authors' => $authors, 'actions' => AuditLogRepository::ACTIONS,
                'filters' => $filters, 'filterError' => implode(' ', array_unique($errors)),
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            OutilsCrud::afficherErreur(503, 'Journal indisponible', 'Réessayez dans quelques instants.');
        }
    }
}
