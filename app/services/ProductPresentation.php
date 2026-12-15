<?php
class ProductPresentation {
    public static function echapperHtml($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function formaterPrix($value) {
        return number_format((float)$value, 0, ',', ' ') . ' Ar';
    }

    public static function image($value, $directory = 'cover') {
        if (!is_string($value) || trim($value) === '') return null;
        $value = trim($value);
        $directories = ['cover', 'products', 'categories', 'platformes', 'icons'];
        if (!in_array($directory, $directories, true) || basename($value) !== $value || str_contains($value, '\\')) return null;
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
}
