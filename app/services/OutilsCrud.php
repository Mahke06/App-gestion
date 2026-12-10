<?php
class OutilsCrud {
    public static function afficherErreur($status, $title, $message) {
        Flight::response()->status($status);
        Flight::render('error', ['title' => $title, 'message' => $message]);
    }

    public static function verifierJetonCsrf($title, $message) {
        $input = Flight::request()->data->getData();
        $token = $input['csrf_token'] ?? null;
        $expected = $_SESSION['csrf_token'] ?? null;
        if (!is_string($token) || !is_string($expected) || !hash_equals($expected, $token)) {
            self::afficherErreur(403, $title, $message);
            return false;
        }
        return true;
    }

    public static function entierPositif($value) {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    }

    public static function texte($value) {
        return is_string($value) ? trim($value) : '';
    }

    public static function recupererNotification($key) {
        $notice = $_SESSION[$key] ?? '';
        unset($_SESSION[$key]);
        return $notice;
    }
}
