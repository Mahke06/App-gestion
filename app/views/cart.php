<?php $title = 'Panier'; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <?php require __DIR__ . '/partials/catalogue-head.php'; ?>
</head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container cart-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <div class="catalogue-section-heading">
        <h1 class="catalogue-title">Mon panier</h1>
        <a href="/games">Continuer mes achats ›</a>
    </div>
    <div data-cart-page>
        <?php $cartContext = 'page'; require __DIR__ . '/partials/cart-content.php'; ?>
    </div>
</main>

</body>
</html>
