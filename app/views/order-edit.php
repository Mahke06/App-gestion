<?php $title = 'Modifier la commande'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?><script src="/js/order-edit.js" defer></script></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container cart-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <h1 class="catalogue-title">Modifier CMD-<?= str_pad((string)$order['id_order'], 5, '0', STR_PAD_LEFT) ?></h1>
    <form method="post" action="/orders/<?= (int)$order['id_order'] ?>/edit" class="orders-panel p-4">
        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
        <p class="text-muted">Quantité 0 pour retirer un jeu.</p>
        <ul class="order-items">
            <?php foreach ($order['lines'] as $line): ?>
                <li class="order-item" data-unit-price="<?= (float)$line['prix_unitaire'] ?>">
                    <div><label for="order-quantity-<?= (int)$line['id_product'] ?>"><?= ProductPresentation::echapperHtml($line['nom_product']) ?></label>
                        <span class="order-item-price"><?= ProductPresentation::formaterPrix($line['prix_unitaire']) ?> / unité</span></div>
                    <input class="form-control order-edit-quantity" type="number" id="order-quantity-<?= (int)$line['id_product'] ?>" name="quantities[<?= (int)$line['id_product'] ?>]" min="0" max="99" value="<?= (int)$line['qte'] ?>" required aria-label="Quantité de <?= ProductPresentation::echapperHtml($line['nom_product']) ?>">
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="cart-total"><span>Total</span><strong data-order-total></strong></p>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-outline-secondary" href="/orders?order=<?= (int)$order['id_order'] ?>">Retour</a>
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>
    </form>
</main>
</body>
</html>
