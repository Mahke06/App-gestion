<?php $title = 'Confirmer la commande'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container cart-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <h1 class="catalogue-title">Confirmer la commande</h1>
    <div class="orders-panel p-4">
        <ul class="order-items">
            <?php foreach ($lines as $line): ?>
                <li class="order-item">
                    <div><strong><?= ProductPresentation::echapperHtml($line['nom_product']) ?></strong>
                        <span class="order-item-price"><?= (int)$line['quantity'] ?> × <?= ProductPresentation::formaterPrix($line['prix']) ?></span></div>
                    <strong><?= ProductPresentation::formaterPrix($line['subtotal']) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="cart-total"><span>Total</span><strong><?= ProductPresentation::formaterPrix($total) ?></strong></p>
        <form method="post" action="/cart/checkout" class="d-flex gap-2 flex-wrap" data-order-confirm>
            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="checkout_token" value="<?= ProductPresentation::echapperHtml($checkoutToken) ?>">
            <a href="/cart" class="btn btn-outline-secondary">Retour au panier</a>
            <button class="btn btn-primary" type="submit">Confirmer la commande</button>
        </form>
    </div>
</main>
</body>
</html>
