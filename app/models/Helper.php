<?php
class Helper {
    public static function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function prix($value) {
        return number_format((float)$value, 0, ',', ' ') . ' Ar';
    }

    public static function image($value, $directory = 'cover') {
        if (!is_string($value) || trim($value) === '') return null;
        $value = trim($value);
        $allowed = ['cover', 'products', 'categories', 'platformes', 'icons'];
        if (!in_array($directory, $allowed, true) || basename($value) !== $value || str_contains($value, '\\')) return null;
        $path = '/images/' . $directory . '/' . $value;
        $root = realpath(__DIR__ . '/../../public/images');
        $file = realpath(__DIR__ . '/../../public' . $path);
        if (!$file || !str_starts_with($file, $root . DIRECTORY_SEPARATOR) || !is_file($file)) return null;
        if (!in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'webp', 'gif', 'avif'], true)) return null;
        return $path;
    }

    public static function productImage($filename) {
        return self::image($filename, 'cover') ?? self::image($filename, 'products');
    }

    public static function text($value) {
        return is_string($value) ? trim($value) : '';
    }

    public static function id($value) {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    }

    public static function csrfOk($title = 'Formulaire expiré', $message = 'Rechargez la page.') {
        $token = Flight::request()->data->csrf_token ?? null;
        $expected = $_SESSION['csrf_token'] ?? null;
        if (!is_string($token) || !is_string($expected) || !hash_equals($expected, $token)) {
            self::error(403, $title, $message);
            return false;
        }
        return true;
    }

    public static function error($status, $title, $message) {
        Flight::response()->status($status);
        Flight::render('error', ['title' => $title, 'message' => $message]);
    }

    public static function flash($key) {
        $value = $_SESSION[$key] ?? '';
        unset($_SESSION[$key]);
        return $value;
    }
}
