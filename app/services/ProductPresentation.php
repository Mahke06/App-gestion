<?php
class ProductPresentation {
    public static function echapperHtml($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function formaterPrix($value) {
        return number_format((float)$value, 0, ',', ' ') . ' Ar';
    }

    public static function image($value) {
        if (!is_string($value) || trim($value) === '') return null;
        $value = trim($value);
        if (filter_var($value, FILTER_VALIDATE_URL) && parse_url($value, PHP_URL_SCHEME) === 'https') return $value;
        $value = preg_replace('#^(?:public/)?images/#', '/images/', $value);
        if (!str_starts_with($value, '/images/')) return null;
        $root = realpath(__DIR__ . '/../../public/images');
        $file = realpath(__DIR__ . '/../../public' . $value);
        if (!$file || !str_starts_with($file, $root . DIRECTORY_SEPARATOR) || !is_file($file)) return null;
        if (!in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'webp', 'gif', 'avif'], true)) return null;
        return $value;
    }
}
