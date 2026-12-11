<?php $title = $catalogue ? 'Tous les jeux' : 'Accueil'; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <?php if (!$catalogue): ?>
        <h1 class="catalogue-title">À découvrir</h1>
        <?php if ($selection): ?>
            <section class="games-grid selection-grid" aria-label="Sélection de jeux">
                <?php foreach ($selection as $game): ?>
                    <?php $compact = false; require __DIR__ . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
        <nav class="category-grid" aria-label="Catégories de jeux">
            <?php
            $mainCategories = array_filter($categories, static fn($item) => in_array($item['nom_category'], ['Action', 'Aventure', 'RPG', 'Simulation'], true));
            foreach ($mainCategories as $item): ?>
                <a class="btn btn-primary category-link" href="/categories/<?= (int)$item['id_category'] ?>"><?= ProductPresentation::echapperHtml($item['nom_category']) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="catalogue-section-heading">
            <h2>Jeux à la une</h2>
            <a href="/games">Voir tous les jeux ›</a>
        </div>
    <?php else: ?>
        <div class="catalogue-section-heading">
            <h1 class="catalogue-title">Tous les jeux</h1>
            <span class="catalogue-count"><?= (int)$total ?> jeu<?= $total > 1 ? 'x' : '' ?></span>
        </div>
        <form class="catalogue-filters catalogue-sort-filters" method="get" data-auto-filters action="/games" aria-label="Filtrer les jeux">
            <div>
                <label class="form-label" for="search">Rechercher</label>
                <?php $searchId = 'search'; require __DIR__ . '/partials/search-input.php'; ?>
            </div>
            <div>
                <label class="form-label" for="categories">Catégorie</label>
                <select class="form-select" id="categories" name="category">
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $item): ?>
                        <option value="<?= (int)$item['id_category'] ?>"<?= $category === (int)$item['id_category'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($item['nom_category']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="platforms">Plateforme</label>
                <select class="form-select" id="platforms" name="platform">
                    <option value="">Toutes</option>
                    <?php foreach ($platforms as $item): ?>
                        <option value="<?= (int)$item['id_platforme'] ?>"<?= $platform === (int)$item['id_platforme'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($item['nom_platforme']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="gameSort">Trier par</label>
                <select class="form-select" id="gameSort" name="sort">
                    <option value="name_asc"<?= $sort === 'name_asc' ? ' selected' : '' ?>>Nom : A à Z</option>
                    <option value="name_desc"<?= $sort === 'name_desc' ? ' selected' : '' ?>>Nom : Z à A</option>
                    <option value="price_asc"<?= $sort === 'price_asc' ? ' selected' : '' ?>>Prix croissant</option>
                    <option value="price_desc"<?= $sort === 'price_desc' ? ' selected' : '' ?>>Prix décroissant</option>
                </select>
            </div>
            <a class="filter-reset" href="/games">Réinitialiser</a>
        </form>
    <?php endif; ?>
    <?php if ($products): ?>
        <section class="games-grid" aria-label="<?= $catalogue ? 'Catalogue de jeux' : 'Jeux à la une' ?>">
            <?php foreach ($products as $game): ?>
                <?php $compact = !$catalogue; require __DIR__ . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <p class="catalogue-empty"><?= $catalogue ? 'Aucun jeu ne correspond à ces filtres.' : 'Aucun jeu disponible pour le moment.' ?></p>
    <?php endif; ?>
    <?php if ($catalogue && $pages > 1): ?>
        <nav class="catalogue-pagination" aria-label="Pages du catalogue">
            <?php for ($number = 1; $number <= $pages; $number++): ?>
                <?php $pageUrl = '/games?' . http_build_query(['q' => $search, 'category' => $category, 'platform' => $platform, 'sort' => $sort, 'page' => $number]); ?>
                <a class="btn <?= $number === $page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= ProductPresentation::echapperHtml($pageUrl) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</main>
</body>
</html>
