<?php
class RequestReplay {
    private const SESSION_KEY = 'request_replays';
    private const MAX_ENTRIES = 256;
    private const LIFETIME = 86400;

    public static function wrap(string $scope, callable $handler): Closure {
        return static function (...$params) use ($scope, $handler) {
            $key = $_POST['request_key'] ?? null;
            if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/D', $key)) {
                return $handler(...$params);
            }

            $token = hash('sha256', $scope . "\0" . $key);
            $records = $_SESSION[self::SESSION_KEY] ?? [];
            $now = time();
            foreach ($records as $recordToken => $record) {
                if (!is_array($record) || ($record['expires_at'] ?? 0) <= $now) {
                    unset($records[$recordToken]);
                }
            }

            if (isset($records[$token])) {
                if (!empty($records[$token]['pending'])) self::uncertainOutcome();
                else self::replay($records[$token]['response']);
                return null;
            }

            $records[$token] = ['expires_at' => $now + self::LIFETIME, 'pending' => true];
            $_SESSION[self::SESSION_KEY] = $records;
            $response = Flight::response();
            $result = $handler(...$params);
            $status = $response->status();
            $location = $response->getHeader('Location');
            $contentType = $response->getHeader('Content-Type') ?? '';
            $body = $response->getBody();

            if ($status >= 200 && $status < 400
                && ($location !== null || (stripos($contentType, 'application/json') !== false && strlen($body) <= 32768))) {
                $records[$token] = [
                    'expires_at' => $now + self::LIFETIME,
                    'pending' => false,
                    'response' => [
                        'status' => $status,
                        'location' => $location,
                        'content_type' => $location === null ? $contentType : null,
                        'body' => $location === null ? $body : '',
                    ],
                ];
                if (count($records) > self::MAX_ENTRIES) {
                    $records = array_slice($records, -self::MAX_ENTRIES, null, true);
                }
            } elseif ($status >= 400) {
                unset($records[$token]);
            }
            $_SESSION[self::SESSION_KEY] = $records;

            return $result;
        };
    }

    private static function replay(array $result): void {
        $response = Flight::response();
        $response->status((int)$result['status']);
        if ($result['location'] !== null) {
            $response->header('Location', $result['location']);
            return;
        }
        if ($result['content_type'] !== '') {
            $response->header('Content-Type', $result['content_type']);
        }
        $response->write($result['body']);
    }

    private static function uncertainOutcome(): void {
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            Flight::response()->status(409)
                ->header('Content-Type', 'application/json; charset=utf-8')
                ->write(json_encode([
                    'success' => false,
                    'error' => 'Cette demande a peut-être été traitée. Vérifiez le résultat avant de recommencer.',
                ], JSON_UNESCAPED_UNICODE));
            return;
        }

        Flight::response()->status(409)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->write('<!doctype html><html lang="fr"><meta charset="utf-8"><title>Envoi à vérifier</title>'
                . '<body><main><h1>Envoi à vérifier</h1><p>Cette demande a peut-être été traitée. '
                . 'Vérifiez le résultat avant de recommencer.</p><a href="/">Retour à l’accueil</a></main></body></html>');
    }
}
