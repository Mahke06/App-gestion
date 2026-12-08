<?php
class ProductPresentation {
    public static function escape($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function price($value) {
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

    // Les descriptions restent du HTML de contenu, sans scripts ni attributs exécutables.
    public static function description($html) {
        if (!is_string($html) || trim($html) === '') return '';
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $render = function ($node) use (&$render) {
            if ($node instanceof DOMText) return self::escape($node->textContent);
            if (!($node instanceof DOMElement)) return '';
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'form'], true)) return '';
            $content = '';
            foreach ($node->childNodes as $child) $content .= $render($child);
            if (!in_array($tag, ['p', 'h2', 'h3', 'ul', 'ol', 'li', 'strong', 'em', 'b', 'i', 'br'], true)) return $content;
            return $tag === 'br' ? '<br>' : '<' . $tag . '>' . $content . '</' . $tag . '>';
        };
        $result = '';
        $body = $dom->getElementsByTagName('body')->item(0);
        if ($body) foreach ($body->childNodes as $node) $result .= $render($node);
        return $result;
    }
}
