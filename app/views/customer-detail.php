<?php $title = $title ?? 'Détail du client'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <a class="catalogue-back" href="/customers">‹ Retour aux clients</a>
    <section class="customer-detail-panel">
        <header class="customer-detail-heading">
            <div>
                <p class="customer-detail-label">Client n° <?= (int)$customer['id_customer'] ?></p>
                <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($customer['nom_customer']) ?></h1>
            </div>
            <a class="btn btn-outline-secondary" href="/customers/<?= (int)$customer['id_customer'] ?>/edit">Modifier</a>
        </header>

        <dl class="customer-detail-facts">
            <div><dt>Compte associé</dt><dd><?= ProductPresentation::echapperHtml($customer['nom_user']) ?></dd></div>
            <div><dt>E-mail</dt><dd><?= ProductPresentation::echapperHtml($customer['email']) ?></dd></div>
            <div><dt>Nombre de commandes</dt><dd><?= (int)$customer['orders_count'] ?></dd></div>
        </dl>

        <h2>Commandes récentes</h2>
        <?php if ($customer['orders']): ?>
            <div class="table-responsive orders-panel">
                <table class="table orders-table">
                    <thead><tr><th scope="col">Commande</th><th scope="col">Articles</th><th scope="col">Montant</th></tr></thead>
                    <tbody>
                    <?php foreach ($customer['orders'] as $order): ?>
                        <tr>
                            <td><a class="order-trigger" href="/orders?order=<?= (int)$order['id_order'] ?>">CMD-<?= str_pad((string)$order['id_order'], 5, '0', STR_PAD_LEFT) ?></a></td>
                            <td><?= (int)$order['articles'] ?></td>
                            <td><?= ProductPresentation::formaterPrix($order['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="catalogue-empty">Ce client n’a aucune commande.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
