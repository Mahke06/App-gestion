<?php
$title = $title ?? 'Tableau de bord';
$formatDate = static function ($value, $format) {
    $date = new DateTimeImmutable($value, new DateTimeZone('UTC'));
    return $date->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format($format);
};
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?><script src="/js/orders.js" defer></script></head>
<body class="auth-page catalogue-page dashboard-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container dashboard-container">
    <?php require __DIR__ . '/../partials/fil-ariane.php'; ?>
    <header class="dashboard-heading">
        <h1 class="catalogue-title">Tableau de bord</h1>

    </header>

    <form class="dashboard-period" method="get" data-auto-filters action="/dashboard">
        <div><label class="form-label" for="dashboardStart">Du</label><input class="form-control" id="dashboardStart" name="start" type="date" required value="<?= ProductPresentation::echapperHtml($startValue) ?>"></div>
        <div><label class="form-label" for="dashboardEnd">Au</label><input class="form-control" id="dashboardEnd" name="end" type="date" required value="<?= ProductPresentation::echapperHtml($endValue) ?>"></div>
        <a href="/dashboard">7 derniers jours</a>
    </form>
    <?php if ($periodError): ?><p class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($periodError) ?></p><?php endif; ?>
    <section class="dashboard-alerts" aria-label="Alertes du magasin">
        <a class="dashboard-alert-link<?= (int)$summary['low_stock_count'] ? ' has-alert' : '' ?>" href="/alertes?onglet=stock">
            <span class="dashboard-alert-icon" aria-hidden="true">&#9888;&#65038;</span><strong><?= (int)$summary['low_stock_count'] ?></strong><span>Jeux en stock bas</span><span class="dashboard-alert-open">Voir</span>
        </a>
        <a class="dashboard-alert-link<?= (int)$summary['overdue_count'] ? ' has-alert' : '' ?>" href="/alertes?onglet=commandes">
            <span class="dashboard-alert-icon" aria-hidden="true">&#9888;&#65038;</span><strong><?= (int)$summary['overdue_count'] ?></strong><span>Commandes en retard</span><span class="dashboard-alert-open">Voir</span>
        </a>
    </section>

    <section class="dashboard-stats" aria-label="Indicateurs du magasin">
        <article class="dashboard-stat">
            <strong><?= (int)$summary['order_count'] ?></strong>
            <span>Commandes sur la période</span>
        </article>
        <article class="dashboard-stat">
            <strong><?= ProductPresentation::echapperHtml(ProductPresentation::formaterPrix($summary['revenue'])) ?></strong>
            <span>Chiffre d’affaires</span>
        </article>
        <article class="dashboard-stat">
            <strong><?= (int)$summary['today_count'] ?></strong>
            <span>Commandes du jour</span>
        </article>
        <article class="dashboard-stat">
            <strong><?= (int)$summary['pending_count'] ?></strong>
            <span>En attente sur la période</span>
        </article>
    </section>

    <div class="dashboard-panels">
        <section class="dashboard-panel dashboard-chart-panel" aria-labelledby="revenueChartHeading">
            <h2 id="revenueChartHeading">Évolution du chiffre d’affaires</h2>
            <svg class="dashboard-chart" viewBox="0 0 640 260" role="img" aria-labelledby="revenueChartTitle revenueChartDescription">
                <title id="revenueChartTitle">Chiffre d’affaires sur la période sélectionnée</title>
                <desc id="revenueChartDescription">Montants des commandes payées, calculés avec les prix unitaires enregistrés.</desc>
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
                <?php foreach ($labelIndices as $labelIndex): ?>
                    <?php $point = $chartData[$labelIndex]; ?>
                    <span><?= ProductPresentation::echapperHtml($formatDate($point['day'], 'd/m')) ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="dashboard-panel dashboard-orders-panel" aria-labelledby="recentOrdersHeading">
            <h2 id="recentOrdersHeading"><a class="dashboard-section-link" href="/orders">Commandes récentes</a></h2>
            <?php if ($recentOrders): ?>
                <div class="table-responsive">
                    <table class="table orders-table dashboard-table">
                        <thead><tr><th scope="col">N°</th><th scope="col">Client</th><th scope="col">Date</th><th scope="col">Statut</th><th scope="col">Montant</th></tr></thead>
                        <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <?php $orderDate = $order['date_creation'] !== '' ? $formatDate($order['date_creation'], 'd/m/Y') : '—'; ?>
                            <tr class="order-row">
                                <td><a class="order-trigger" href="/orders/<?= (int)$order['id_order'] ?>" aria-label="Voir la commande <?= (int)$order['id_order'] ?>">#<?= (int)$order['id_order'] ?></a></td>
                                <td><?= ProductPresentation::echapperHtml($order['nom_customer']) ?></td>
                                <td><?= ProductPresentation::echapperHtml($orderDate) ?></td>
                                <td><?= ProductPresentation::echapperHtml($order['statut']) ?></td>
                                <td><?= ProductPresentation::echapperHtml(ProductPresentation::formaterPrix($order['total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="dashboard-empty">Aucune commande sur cette période.</p>
            <?php endif; ?>
        </section>
    </div>

    <section class="dashboard-panel dashboard-activity-panel" aria-labelledby="recentActivityHeading">
        <div class="catalogue-section-heading">
            <h2 id="recentActivityHeading">Activité récente</h2>
            <?php if (($_SESSION['user']['role'] ?? null) === 'Admin'): ?><a href="/admin/journal">Voir tout</a><?php endif; ?>
        </div>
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
            <p class="dashboard-empty">Aucune activité sur cette période.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
