<?php

class AuditLogController
{
    private static function date($value, DateTimeZone $timezone)
    {
        if (!is_string($value) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) {
            return false;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);

        if ($date && $date->format('Y-m-d') === $value) {
            return $date;
        }

        return false;
    }

    public static function index(): void
    {
        try {
            $repo = new AuditLogModel(Flight::db());
            $authors = $repo->authors();
            $input = Flight::request()->query->getData();

            $timezone = new DateTimeZone('Indian/Antananarivo');
            $utc = new DateTimeZone('UTC');

            $errors = [];
            $dates = [
                'start' => false,
                'end' => false,
            ];

            foreach ($dates as $key => $_) {
                if (($input[$key] ?? '') === '') {
                    continue;
                }

                $dates[$key] = self::date($input[$key], $timezone);

                if (!$dates[$key]) {
                    $errors[] = 'Choisissez des dates valides.';
                }
            }

            if ($dates['start'] && $dates['end'] && $dates['start'] > $dates['end']) {
                $errors[] = 'La date de début doit être avant la date de fin.';
            }

            $action = $input['action'] ?? '';
            if (!is_string($action)) {
                $action = '';
            }

            if ($action !== '' && !isset(AuditLogModel::ACTIONS[$action])) {
                $errors[] = 'Choisissez une action de la liste.';
                $action = '';
            }

            $author = null;
            if (($input['author'] ?? '') !== '') {
                $author = Helper::id($input['author']);

                $authorIds = array_map('intval', array_column($authors, 'id_user'));
                if (!$author || !in_array($author, $authorIds, true)) {
                    $errors[] = 'Choisissez un auteur de la liste.';
                }
            }

            $startValue = '';
            if ($dates['start']) {
                $startValue = $dates['start']->format('Y-m-d');
            }

            $endValue = '';
            if ($dates['end']) {
                $endValue = $dates['end']->format('Y-m-d');
            }

            $filters = [
                'start' => $startValue,
                'end' => $endValue,
                'action' => $action,
                'author' => $author,
            ];

            if ($errors) {
                Flight::response()->status(422);
                $result = ['activities' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
            } else {
                $from = null;
                if ($dates['start']) {
                    $from = $dates['start']->setTimezone($utc)->format('Y-m-d H:i:s');
                }

                $until = null;
                if ($dates['end']) {
                    $until = $dates['end']->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
                }

                $page = Helper::id($input['page'] ?? 1);
                if (!$page) {
                    $page = 1;
                }

                $result = $repo->listing([
                    'from' => $from,
                    'until' => $until,
                    'action' => $action,
                    'author' => $author,
                ], $page);
            }

            Flight::render('admin/journal', array_merge($result, [
                'title' => 'Journal des actions',
                'authors' => $authors,
                'actions' => AuditLogModel::ACTIONS,
                'filters' => $filters,
                'filterError' => implode(' ', array_unique($errors)),
            ]));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Helper::error(503, 'Journal indisponible', 'Réessayez dans quelques instants.');
        }
    }
}
