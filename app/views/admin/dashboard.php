<?php
$title = $title ?? 'Tableau de bord';
$formatDate = static function ($value, $format) {
    $date = new DateTimeImmutable($value);
    return $date->format($format);
};
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page dashboard-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container dashboard-container">
    <header class="dashboard-heading">
        <h1 class="catalogue-title">Tableau de bord</h1>
        <p>Vue générale de l’activité de GAMESTORE</p>
    </header>

    <section class="dashboard-stats" aria-label="Indicateurs du magasin">
        <article class="dashboard-stat">
            <strong><?= (int)$summary['order_count'] ?></strong>
            <span>Commandes</span>
        </article>
        <article class="dashboard-stat">
            <strong><?= ProductPresentation::echapperHtml(ProductPresentation::formaterPrix($summary['revenue'])) ?></strong>
            <span>Chiffre d’affaires</span>
        </article>
        <article class="dashboard-stat">
            <strong><?= (int)$summary['product_count'] ?></strong>
            <span>Jeux au catalogue</span>
        </article>
        <article class="dashboard-stat">
            <strong><?= (int)$summary['customer_count'] ?></strong>
            <span>Clients</span>
        </article>
    </section>

    <div class="dashboard-panels">
        <section class="dashboard-panel dashboard-chart-panel" aria-labelledby="revenueChartHeading">
            <h2 id="revenueChartHeading">Évolution du chiffre d’affaires</h2>
            <svg class="dashboard-chart" viewBox="0 0 640 260" role="img" aria-labelledby="revenueChartTitle revenueChartDescription">
                <title id="revenueChartTitle">Chiffre d’affaires des sept derniers jours</title>
                <desc id="revenueChartDescription">Les ventes sont calculées à partir des paiements enregistrés dans le journal d’audit.</desc>
                <g class="dashboard-chart-grid" aria-hidden="true">
                    <line x1="20" y1="43" x2="620" y2="43"></line>
                    <line x1="20" y1="84" x2="620" y2="84"></line>
                    <line x1="20" y1="125" x2="620" y2="125"></line>
                    <line x1="20" y1="166" x2="620" y2="166"></line>
                    <line x1="20" y1="207" x2="620" y2="207"></line>
                </g>
                <polyline class="dashboard-chart-line" points="<?= ProductPresentation::echapperHtml($chartPoints) ?>"></polyline>
                <?php foreach ($chartData as $point): ?>
                    <circle class="dashboard-chart-point" cx="<?= ProductPresentation::echapperHtml($point['x']) ?>" cy="<?= ProductPresentation::echapperHtml($point['y']) ?>" r="3">
                        <title><?= ProductPresentation::echapperHtml($formatDate($point['day'], 'd/m')) ?> : <?= ProductPresentation::echapperHtml(ProductPresentation::formaterPrix($point['revenue'])) ?></title>
                    </circle>
                <?php endforeach; ?>
            </svg>
            <div class="dashboard-chart-labels" aria-hidden="true">
                <?php foreach ($chartData as $point): ?>
                    <span><?= ProductPresentation::echapperHtml($formatDate($point['day'], 'd/m')) ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="dashboard-panel dashboard-orders-panel" aria-labelledby="recentOrdersHeading">
            <h2 id="recentOrdersHeading">Commandes récentes</h2>
            <?php if ($recentOrders): ?>
                <div class="table-responsive">
                    <table class="table orders-table dashboard-table">
                        <thead><tr><th scope="col">N°</th><th scope="col">Client</th><th scope="col">Date</th><th scope="col">Montant</th></tr></thead>
                        <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <?php $orderDate = $order['date_creation'] !== '' ? $formatDate($order['date_creation'], 'd/m/Y') : '—'; ?>
                            <tr>
                                <td>#<?= (int)$order['id_order'] ?></td>
                                <td><?= ProductPresentation::echapperHtml($order['nom_customer']) ?></td>
                                <td><?= ProductPresentation::echapperHtml($orderDate) ?></td>
                                <td><?= ProductPresentation::echapperHtml(ProductPresentation::formaterPrix($order['total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="dashboard-empty">Aucune commande enregistrée.</p>
            <?php endif; ?>
        </section>
    </div>

    <section class="dashboard-panel dashboard-activity-panel" aria-labelledby="recentActivityHeading">
        <h2 id="recentActivityHeading">Activité récente</h2>
        <?php if ($recentActivity): ?>
            <div class="table-responsive">
                <table class="table orders-table dashboard-table">
                    <thead><tr><th scope="col">Date</th><th scope="col">Événement</th><th scope="col">Utilisateur</th><th scope="col">Détail</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentActivity as $activity): ?>
                        <tr>
                            <td><?= ProductPresentation::echapperHtml($formatDate($activity['date_creation'], 'd/m/Y H:i')) ?></td>
                            <td><?= ProductPresentation::echapperHtml($activity['activite']) ?></td>
                            <td><?= ProductPresentation::echapperHtml($activity['nom_user']) ?></td>
                            <td><?= ProductPresentation::echapperHtml($activity['commentaire'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="dashboard-empty">Aucune activité enregistrée.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>