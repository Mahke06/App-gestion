<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page category-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/fil-ariane.php'; ?>
    <header class="category-heading">
        <h1 class="catalogue-title">Catégories</h1>
        <p>Explorez les jeux par catégorie</p>
    </header>

    <?php if ($categories): ?>
        <nav class="category-grid category-tiles" aria-label="Catégories de jeux">
            <?php foreach ($categories as $item): ?>
                <?php $image = ProductPresentation::image($item['img'] ?? null, 'categories'); ?>
                <article class="category-tile-wrap">
                    <a class="category-tile" href="/categories/<?= (int)$item['id_category'] ?>">
                        <?php if ($image !== null): ?>
                            <img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy">
                        <?php endif; ?>
                        <span><?= ProductPresentation::echapperHtml($item['nom_category']) ?></span>
                    </a>
                </article>
            <?php endforeach; ?>
        </nav>
    <?php else: ?>
        <p class="catalogue-empty">Aucune catégorie n’est disponible pour le moment.</p>
    <?php endif; ?>
</main>
</body>
</html>
