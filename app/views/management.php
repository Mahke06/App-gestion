<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <h1 class="catalogue-title">Gestion des ressources</h1>
    <nav class="resource-grid" aria-label="Gestion des ressources">
        <?php foreach ($resources as $resource): ?>
            <a class="card resource-card" href="<?= ProductPresentation::echapperHtml($resource['url']) ?>">
                <div class="card-body">
                    <h2><?= ProductPresentation::echapperHtml($resource['label']) ?></h2>
                    <strong class="resource-count"><?= (int)$resource['count'] ?></strong>
                    <span class="resource-open">Gérer  </span>
                </div>
            </a>
        <?php endforeach; ?>
    </nav>
</main>
</body>
</html>
