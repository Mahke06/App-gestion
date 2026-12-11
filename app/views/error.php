<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="catalogue-empty">
        <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($title) ?></h1>
        <p><?= ProductPresentation::echapperHtml($message) ?></p>
        <a class="btn btn-primary" href="/">Retour à l’accueil</a>
    </section>
</main>
</body>
</html>
