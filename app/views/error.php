<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <section class="catalogue-empty">
        <h1 class="catalogue-title"><?= ProductPresentation::escape($title) ?></h1>
        <p><?= ProductPresentation::escape($message) ?></p>
        <a class="btn btn-primary" href="/">Retour à l’accueil</a>
    </section>
</main>
</body>
</html>
