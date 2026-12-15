<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container alert-page">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <header class="management-heading">
        <h1 class="catalogue-title">Alertes</h1>
    </header>

    <ul class="nav nav-tabs alert-tabs" aria-label="Types d’alertes">
        <li class="nav-item">
            <a class="nav-link<?= $tab === 'stock' ? ' active' : '' ?>" href="/alertes?onglet=stock"<?= $tab === 'stock' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">&#9888;&#65038;</span> Stock bas <span class="badge text-bg-secondary ms-1"><?= count($stockBas) ?></span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link<?= $tab === 'commandes' ? ' active' : '' ?>" href="/alertes?onglet=commandes"<?= $tab === 'commandes' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">&#9888;&#65038;</span> Commandes en retard <span class="badge text-bg-secondary ms-1"><?= count($commandesEnRetard) ?></span></a>
        </li>
    </ul>

    <section class="management-panel" aria-label="<?= $tab === 'stock' ? 'Jeux en stock bas' : 'Commandes en retard' ?>">
        <?php if ($tab === 'stock' && $stockBas): ?>
            <p class="text-muted small">Stock bas : <?= (int)$stockSeuil ?> jeux ou moins.</p>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Jeu</th><th scope="col">Stock restant</th><th scope="col">Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($stockBas as $product): ?>
                        <tr>
                            <td><?= ProductPresentation::echapperHtml($product['nom_product']) ?></td>
                            <td><?= (int)$product['quantite'] ?><?= (int)$product['quantite'] === 0 ? ' · Rupture' : '' ?></td>
                            <td><a class="btn btn-outline-primary btn-sm" href="/gestion/jeux/<?= (int)$product['id_product'] ?>/modifier">Voir le jeu</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($tab === 'commandes' && $commandesEnRetard): ?>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Commande</th><th scope="col">Client</th><th scope="col">Créée le</th><th scope="col">Total</th><th scope="col">Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($commandesEnRetard as $order): ?>
                        <?php $createdAt = (new DateTimeImmutable($order['created_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i'); ?>
                        <tr>
                            <td>CMD-<?= str_pad((string)$order['id_order'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= ProductPresentation::echapperHtml($order['nom_customer']) ?></td>
                            <td><?= ProductPresentation::echapperHtml($createdAt) ?></td>
                            <td><?= ProductPresentation::formaterPrix($order['total']) ?></td>
                            <td><a class="btn btn-outline-primary btn-sm" href="/orders/<?= (int)$order['id_order'] ?>">Voir la commande</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="catalogue-empty">Aucune alerte.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
