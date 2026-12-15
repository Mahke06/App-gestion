<?php
$title = 'Modifier la commande';
$articleCount = array_sum(array_column($order['lines'], 'qte'));
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?><script src="/js/order-edit.js" defer></script></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container cart-container confirmation-container">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <h1 class="catalogue-title">Modifier CMD-<?= str_pad((string)$order['id_order'], 5, '0', STR_PAD_LEFT) ?></h1>
    <form method="post" action="/orders/<?= (int)$order['id_order'] ?>/edit" class="confirmation-layout">
        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
        <section class="card confirmation-panel" aria-labelledby="orderEditArticles">
            <header class="confirmation-heading">
                <h2 id="orderEditArticles">Articles</h2>
                <span>Quantité 0 pour retirer un jeu</span>
            </header>
            <ul class="confirmation-products">
                <?php foreach ($order['lines'] as $line): ?>
                    <?php $image = ProductPresentation::productImage($line['img']); ?>
                    <li class="confirmation-product order-edit-product" data-unit-price="<?= (float)$line['prix_unitaire'] ?>">
                        <a class="confirmation-cover" href="/product/<?= (int)$line['id_product'] ?>" aria-label="<?= ProductPresentation::echapperHtml($line['nom_product']) ?>">
                            <?php if ($image): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" width="72" height="92"><?php endif; ?>
                        </a>
                        <div class="confirmation-info">
                            <a class="confirmation-name" href="/product/<?= (int)$line['id_product'] ?>"><?= ProductPresentation::echapperHtml($line['nom_product']) ?></a>
                            <span class="badge confirmation-platform"><?= ProductPresentation::echapperHtml($line['nom_platforme']) ?></span>
                            <span class="confirmation-unit"><?= ProductPresentation::formaterPrix($line['prix_unitaire']) ?> / unité</span>
                            <?php if (!$line['disponible']): ?><span class="confirmation-unit">Indisponible — quantité 0 pour retirer.</span><?php endif; ?>
                            <?php if ($line['disponible'] && (int)$line['qte'] > (int)$line['stock']): ?><span class="text-danger">Stock disponible : <?= (int)$line['stock'] ?></span><?php endif; ?>
                        </div>
                        <div class="order-edit-controls">
                            <label for="order-quantity-<?= (int)$line['id_product'] ?>">Quantité</label>
                            <input class="form-control order-edit-quantity" type="number" id="order-quantity-<?= (int)$line['id_product'] ?>" name="quantities[<?= (int)$line['id_product'] ?>]" min="0" max="<?= $line['disponible'] ? min(99, (int)$line['stock']) : 0 ?>" value="<?= (int)$line['qte'] ?>" required>
                            <strong class="confirmation-amount" data-order-subtotal><?= ProductPresentation::formaterPrix($line['qte'] * $line['prix_unitaire']) ?></strong>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <aside class="card confirmation-panel confirmation-summary" aria-labelledby="orderEditSummary">
            <div class="confirmation-heading">
                <h2 id="orderEditSummary">Récapitulatif</h2>
                <span class="confirmation-status">En attente</span>
            </div>
            <div class="confirmation-subtotal"><span>Articles</span><span data-order-count><?= (int)$articleCount ?></span></div>
            <p class="confirmation-total"><span>Total</span><strong data-order-total><?= ProductPresentation::formaterPrix($order['total']) ?></strong></p>
            <div class="confirmation-actions">
                <button class="btn btn-primary" type="submit">Enregistrer</button>
                <a class="btn btn-outline-secondary" href="/orders/<?= (int)$order['id_order'] ?>">Retour à la commande</a>
            </div>
        </aside>
    </form>
</main>
</body>
</html>
