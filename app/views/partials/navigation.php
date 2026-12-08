<?php
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? null;
$navigation = [
    ['label' => 'Accueil', 'url' => '/', 'ready' => true],
    ['label' => 'Tous les jeux', 'url' => '/games', 'ready' => true],
    ['label' => 'Catégories', 'url' => '/games#categories', 'ready' => true],
    ['label' => 'Plateformes', 'url' => '/games#platforms', 'ready' => true],
    ['label' => 'Compte', 'url' => '/login', 'ready' => true],
    ['label' => 'Commandes', 'url' => '/orders', 'ready' => false, 'roles' => ['Utilisateur', 'Gestionnaire', 'Admin']],
    ['label' => 'Clients', 'url' => '/customers', 'ready' => false, 'roles' => ['Gestionnaire', 'Admin']],
    ['label' => 'Tableau de bord', 'url' => '/dashboard', 'ready' => false, 'roles' => ['Gestionnaire', 'Admin']],
    ['label' => 'Utilisateurs', 'url' => '/users', 'ready' => false, 'roles' => ['Admin']],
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
        <span>MGA</span>
        <a href="/login" class="app-user"><?= $navEscape($user['nom_user'] ?? 'Invité') ?></a>
    </div>
</header>
<aside class="app-sidebar">
    <p class="app-menu-label">MENU</p>
    <nav class="nav flex-column" aria-label="Navigation principale">
        <?php foreach ($navigation as $item): ?>
            <?php
            if (isset($item['roles']) && (!$user || !in_array($role, $item['roles'], true))) continue;
            $active = $item['url'] === $currentPath || ($item['url'] === '/games' && str_starts_with($currentPath, '/product/')) || ($item['url'] === '/login' && $currentPath === '/register');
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
