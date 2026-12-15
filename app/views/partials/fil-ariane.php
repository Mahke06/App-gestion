<?php
// Un fil commun à toutes les pages, basé sur les routes du site.
(static function ($currentTitle) {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (in_array($path, ['/', '/home'], true)) return;
    $labels = [
        '/games' => 'Jeux', '/produits' => 'Jeux', '/categories' => 'Catégories',
        '/platformes' => 'Plateformes', '/login' => 'Connexion', '/register' => 'Inscription',
        '/orders' => 'Commandes', '/profil' => 'Profil', '/bibliotheque' => 'Bibliothèque',
        '/dashboard' => 'Tableau de bord', '/customers' => 'Clients',
        '/alertes' => 'Alertes',
        '/corbeille' => 'Corbeille',
        '/gestion' => 'Gestion des ressources',
        '/gestion/jeux' => 'Gestion des jeux', '/gestion/categories' => 'Gestion des catégories',
        '/gestion/platformes' => 'Gestion des plateformes',
        '/gestion/comptes' => 'Gestion des comptes',
        '/register/confirmation' => 'Confirmer l’inscription',
        '/admin/journal' => 'Journal des actions',
    ];
    $parents = [];
    if (str_starts_with($path, '/gestion/') || $path === '/customers' || str_starts_with($path, '/customers/') || $path === '/admin/journal' || str_starts_with($path, '/corbeille')) {
        $parents['/gestion'] = $labels['/gestion'];
    }
    if (str_starts_with($path, '/product/')) $parents['/games'] = 'Jeux';
    foreach (['/categories', '/platformes', '/orders', '/customers', '/gestion/jeux', '/gestion/categories', '/gestion/platformes', '/gestion/comptes'] as $parent) {
        if (str_starts_with($path, $parent . '/')) $parents[$parent] = $labels[$parent];
    }
    if (preg_match('#^/orders/(\d+)/edit$#', $path, $match)) $parents['/orders/' . $match[1]] = 'Commande #' . $match[1];
    if ($path === '/bibliotheque') $parents['/profil'] = 'Profil';
    $label = $labels[$path] ?? $currentTitle ?? 'Page';
    ?>
    <nav class="site-breadcrumbs" aria-label="Fil d’Ariane">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Accueil</a></li>
            <?php foreach ($parents as $url => $name): ?>
                <li class="breadcrumb-item"><a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a></li>
            <?php endforeach; ?>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8') ?></li>
        </ol>
    </nav>
    <?php
})($title ?? null);
