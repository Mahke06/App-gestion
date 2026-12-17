<?php

class Helper
{
    public static function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function prix($value)
    {
        return number_format((float) $value, 0, ',', ' ') . ' Ar';
    }

    public static function image($value, $directory = 'cover')
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        $value = trim($value);
        $allowed = ['cover', 'products', 'categories', 'platformes', 'icons'];

        if (!in_array($directory, $allowed, true)) {
            return null;
        }

        if (basename($value) !== $value) {
            return null;
        }

        if (str_contains($value, '\\')) {
            return null;
        }

        $path = '/images/' . $directory . '/' . $value;
        $root = realpath(__DIR__ . '/../../public/images');
        $file = realpath(__DIR__ . '/../../public' . $path);

        if (!$file) {
            return null;
        }

        if (!str_starts_with($file, $root . DIRECTORY_SEPARATOR)) {
            return null;
        }

        if (!is_file($file)) {
            return null;
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $allowedExtensions = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'avif'];

        if (!in_array($extension, $allowedExtensions, true)) {
            return null;
        }

        return $path;
    }

    public static function productImage($filename)
    {
        $image = self::image($filename, 'cover');

        if ($image !== null) {
            return $image;
        }

        return self::image($filename, 'products');
    }

    public static function text($value)
    {
        if (is_string($value)) {
            return trim($value);
        }

        return '';
    }

    public static function id($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id) {
            return $id;
        }

        return null;
    }

    public static function csrfOk($title = 'Formulaire expiré', $message = 'Rechargez la page.')
    {
        $token = Flight::request()->data->csrf_token ?? null;
        $expected = $_SESSION['csrf_token'] ?? null;

        if (!is_string($token) || !is_string($expected) || !hash_equals($expected, $token)) {
            self::error(403, $title, $message);
            return false;
        }

        return true;
    }

    public static function error($status, $title, $message)
    {
        Flight::response()->status($status);
        Flight::render('error', [
            'title' => $title,
            'message' => $message,
        ]);
    }

    public static function flash($key)
    {
        $value = '';
        if (isset($_SESSION[$key])) {
            $value = $_SESSION[$key];
        }

        unset($_SESSION[$key]);

        return $value;
    }
}
