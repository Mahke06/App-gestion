<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page platform-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <header class="category-heading">
        <h1 class="catalogue-title">Plateformes</h1>
        <p>Découvrez les jeux selon votre plateforme</p>
    </header>

    <?php if ($platforms): ?>
        <section class="platform-grid" aria-label="Plateformes de jeux">
            <?php foreach ($platforms as $item): ?>
                <?php $image = ProductPresentation::image($item['img'] ?? null); ?>
                <article class="platform-tile">
                    <div class="platform-art">
                        <?php if ($image !== null): ?>
                            <img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy">
                        <?php endif; ?>
                    </div>
                    <h2><?= ProductPresentation::echapperHtml($item['nom_platforme']) ?></h2>
                    <a class="btn btn-primary platform-action" href="/platformes/<?= (int)$item['id_platforme'] ?>">
                        <span>Voir les jeux</span><span aria-hidden="true">→</span>
                    </a>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <p class="catalogue-empty">Aucune plateforme n’est disponible pour le moment.</p>
    <?php endif; ?>
</main>
</body>
</html>
