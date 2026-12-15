<?php
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? null;
$canUseCart = $role === 'Utilisateur';
$navigation = [
    ['label' => 'Accueil', 'url' => '/', 'ready' => true],
    ['label' => 'Tous les jeux', 'url' => '/games', 'ready' => true],
    ['label' => 'Catégories', 'url' => '/categories', 'ready' => true],
    ['label' => 'Plateformes', 'url' => '/platformes', 'ready' => true],
    ['label' => 'Gestion des ressources', 'url' => '/gestion', 'ready' => true, 'roles' => ['Gestionnaire', 'Admin']],
    ['label' => 'Corbeille', 'url' => '/corbeille', 'ready' => true, 'roles' => ['Gestionnaire', 'Admin']],
    ['label' => 'Commandes', 'url' => '/orders', 'ready' => true, 'roles' => ['Utilisateur', 'Gestionnaire', 'Admin']],
    ['label' => 'Tableau de bord', 'url' => '/dashboard', 'ready' => true, 'roles' => ['Gestionnaire', 'Admin']],
    ['label' => 'Alertes', 'url' => '/alertes', 'ready' => true, 'roles' => ['Gestionnaire', 'Admin']],
    ['label' => 'Journal des actions', 'url' => '/admin/journal', 'ready' => true, 'roles' => ['Admin']],
];
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/login', PHP_URL_PATH);
$navEscape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<header class="navbar app-topbar">
    <a class="navbar-brand app-brand" href="/">
        <img src="/images/logo.png" width="28" height="28" alt="">
        <span>GAMESTORE</span>
    </a>
    <div class="app-session">
        <span>MGA ONLY</span>
        <a href="<?= $user ? '/profil' : '/login' ?>" class="app-user"><?= $navEscape($user['nom_user'] ?? 'Invité') ?></a>
    </div>
</header>
<aside class="app-sidebar">
    <p class="app-menu-label">MENU</p>
    <nav class="nav flex-column" aria-label="Navigation principale">
        <?php foreach ($navigation as $item): ?>
            <?php
            if (isset($item['roles']) && (!$user || !in_array($role, $item['roles'], true))) continue;
            $active = $item['url'] === $currentPath
                || ($item['url'] === '/gestion' && (str_starts_with($currentPath, '/gestion/') || $currentPath === '/customers' || str_starts_with($currentPath, '/customers/')))
                || ($item['url'] === '/corbeille' && str_starts_with($currentPath, '/corbeille/'))
                || ($item['url'] === '/profil' && $currentPath === '/bibliotheque')
                || ($item['url'] === '/orders' && str_starts_with($currentPath, '/orders/'))
                || ($item['url'] === '/games' && str_starts_with($currentPath, '/product/'))
                || ($item['url'] === '/alertes' && $currentPath === '/alertes')
                || ($item['url'] === '/admin/journal' && $currentPath === '/admin/journal')
                || ($item['url'] === '/login' && $currentPath === '/register');
            ?>
            <?php if ($item['ready']): ?>
                <a class="nav-link<?= $active ? ' active' : '' ?>" href="<?= $navEscape($item['url']) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
                    <span><?= $navEscape($item['label']) ?></span><span aria-hidden="true">›</span>
                </a>
            <?php else: ?>
                <span class="nav-link disabled" aria-disabled="true"><?= $navEscape($item['label']) ?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
</aside>

<script src="/js/network-resilience.js" defer></script>
<?php if ($canUseCart): ?>
    <button class="btn cart-floating" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer" aria-label="Ouvrir le panier : <?= (int)array_sum($_SESSION['cart'] ?? []) ?> article(s)">
        <img src="/images/icons/shopping-cart.png" width="28" height="28" alt="">
        <span class="cart-floating-count" data-cart-count><?= (int)array_sum($_SESSION['cart'] ?? []) ?></span>
    </button>
    <div class="offcanvas offcanvas-end cart-drawer" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerTitle">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title" id="cartDrawerTitle">Mon panier</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer le panier"></button>
        </div>
        <div class="cart-drawer-error" role="alert" hidden></div>
        <div class="offcanvas-body" id="cartDrawerBody" aria-live="polite"></div>
    </div>
    <?php require __DIR__ . '/payment-modal.php'; ?>
    <script src="/js/cart-drawer.js" defer></script>
    <script src="/js/cart.js" defer></script>
<?php endif; ?>
