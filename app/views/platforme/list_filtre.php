<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page platform-filter-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <a class="catalogue-back" href="/platformes">‹ Toutes les plateformes</a>
    <div class="catalogue-section-heading">
        <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?></h1>
        <span class="catalogue-count"><?= (int)$total ?> jeu<?= $total > 1 ? 'x' : '' ?></span>
    </div>

    <form class="catalogue-filters category-filters" method="get"
          action="/platformes/<?= (int)$platform['id_platforme'] ?>" aria-label="Rechercher et trier les jeux">
        <div>
            <label class="form-label" for="platform-search">Rechercher un jeu</label>
            <input class="form-control" id="platform-search" name="q" type="search"
                   maxlength="100" placeholder="Nom du jeu"
                   value="<?= ProductPresentation::echapperHtml($search) ?>">
        </div>
        <div>
            <label class="form-label" for="platform-sort">Trier par prix</label>
            <select class="form-select" id="platform-sort" name="sort">
                <option value="price_asc"<?= $sort === 'price_asc' ? ' selected' : '' ?>>Prix croissant</option>
                <option value="price_desc"<?= $sort === 'price_desc' ? ' selected' : '' ?>>Prix décroissant</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Appliquer</button>
        <a class="filter-reset" href="/platformes/<?= (int)$platform['id_platforme'] ?>">Réinitialiser</a>
    </form>

    <?php if ($products): ?>
        <section class="games-grid" aria-label="Jeux sur <?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?>">
            <?php foreach ($products as $game): ?>
                <?php $compact = false; require __DIR__ . '/../partials/product-card.php'; ?>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <p class="catalogue-empty">Aucun jeu ne correspond à cette recherche sur cette plateforme.</p>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
        <nav class="catalogue-pagination" aria-label="Pages des jeux">
            <?php for ($number = 1; $number <= $pages; $number++): ?>
                <?php $pageUrl = '/platformes/' . (int)$platform['id_platforme'] . '?' . http_build_query(['q' => $search, 'sort' => $sort, 'page' => $number]); ?>
                <a class="btn <?= $number === $page ? 'btn-primary' : 'btn-outline-secondary' ?>"
                   href="<?= ProductPresentation::echapperHtml($pageUrl) ?>"
                   <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</main>
</body>
</html>
