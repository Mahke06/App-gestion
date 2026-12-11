<?php $title = $manager ? 'Commandes' : 'Mes commandes'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <?php require __DIR__ . '/partials/catalogue-head.php'; ?>
    <script src="/js/orders.js" defer></script>
</head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container orders-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <div class="catalogue-section-heading">
        <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($title) ?></h1>
        <span class="catalogue-count"><?= (int)$total ?> commande<?= $total > 1 ? 's' : '' ?></span>
    </div>
    <form class="catalogue-filters orders-filters<?= $manager ? ' orders-filters-staff' : '' ?>" method="get" action="/orders" data-auto-filters aria-label="Filtrer et trier les commandes">
        <div>
            <label class="form-label" for="orderStart">Du</label>
            <input class="form-control" id="orderStart" type="date" name="start" value="<?= ProductPresentation::echapperHtml($filters['start']) ?>">
        </div>
        <div>
            <label class="form-label" for="orderEnd">Au</label>
            <input class="form-control" id="orderEnd" type="date" name="end" value="<?= ProductPresentation::echapperHtml($filters['end']) ?>">
        </div>
        <div>
            <label class="form-label" for="orderStatus">Statut</label>
            <select class="form-select" id="orderStatus" name="status">
                <option value="">Tous les statuts</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= (int)$status['id_statut'] ?>"<?= (int)$filters['status'] === (int)$status['id_statut'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($status['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($manager): ?>
            <div>
                <label class="form-label" for="orderClient">Client</label>
                <select class="form-select" id="orderClient" name="client">
                    <option value="">Tous les clients</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= (int)$client['id_customer'] ?>"<?= (int)$filters['client'] === (int)$client['id_customer'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($client['nom_customer']) ?> (#<?= (int)$client['id_customer'] ?>)<?= $client['deleted_at'] ? ' · Supprimé' : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div>
            <label class="form-label" for="orderSort">Trier par</label>
            <select class="form-select" id="orderSort" name="sort">
                <option value="date_desc"<?= $filters['sort'] === 'date_desc' ? ' selected' : '' ?>>Date : plus récente</option>
                <option value="date_asc"<?= $filters['sort'] === 'date_asc' ? ' selected' : '' ?>>Date : plus ancienne</option>
                <option value="amount_asc"<?= $filters['sort'] === 'amount_asc' ? ' selected' : '' ?>>Montant croissant</option>
                <option value="amount_desc"<?= $filters['sort'] === 'amount_desc' ? ' selected' : '' ?>>Montant décroissant</option>
            </select>
        </div>
        <a class="filter-reset" href="/orders">Réinitialiser</a>
    </form>
    <?php if ($filterError): ?><div class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($filterError) ?></div><?php endif; ?>
    <?php $notice = OutilsCrud::recupererNotification('order_notice'); ?>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>
    <?php if ($orders): ?>
        <div class="table-responsive orders-panel">
            <table class="table orders-table">
                <thead>
                    <tr>
                        <th scope="col">Référence</th>
                        <?php if ($manager): ?><th scope="col">Client</th><?php endif; ?>
                        <th scope="col">Date</th><th scope="col">Statut</th>
                        <th scope="col" class="order-quantity">Articles</th>
                        <th scope="col" class="order-amount">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr class="order-row">
                            <td>
                                <button class="order-trigger" type="button" data-bs-toggle="modal" data-bs-target="#orderDetails" data-order-id="<?= (int)$order['id_order'] ?>" aria-label="Détails de la commande <?= (int)$order['id_order'] ?>">
                                    CMD-<?= str_pad((string)$order['id_order'], 5, '0', STR_PAD_LEFT) ?>
                                </button>
                            </td>
                            <?php if ($manager): ?><td class="order-customer"><?= ProductPresentation::echapperHtml($order['nom_customer']) ?></td><?php endif; ?>
                            <td><?= ProductPresentation::echapperHtml((new DateTimeImmutable($order['created_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i')) ?></td>
                            <td><span class="badge order-status <?= $order['statut'] === 'Payée' ? 'text-bg-success' : ($order['statut'] === 'Annulée' ? 'text-bg-secondary' : 'text-bg-warning') ?>"><?= ProductPresentation::echapperHtml($order['statut']) ?></span></td>
                            <td class="order-quantity"><?= (int)$order['articles'] ?></td>
                            <td class="order-amount"><?= ProductPresentation::formaterPrix($order['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="catalogue-pagination" aria-label="Pages des commandes">
                <?php $paginationFilters = array_filter($filters, static fn($value) => $value !== '' && $value !== null); ?>
                <?php for ($number = 1; $number <= $pages; $number++): ?>
                    <?php $pageUrl = '/orders?' . http_build_query(array_merge($paginationFilters, ['page' => $number])); ?>
                    <a class="btn <?= $number === $page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= ProductPresentation::echapperHtml($pageUrl) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <p class="catalogue-empty"><?= $hasFilters || $filterError ? 'Aucune commande ne correspond à ces filtres.' : 'Aucune commande pour le moment.' ?></p>
    <?php endif; ?>
</main>
<div class="modal fade order-modal" id="orderDetails" tabindex="-1" aria-labelledby="orderDetailsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="orderDetailsTitle">Détails de la commande</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="orderDetailsBody" aria-live="polite"></div>
            <div class="modal-footer" id="orderDetailsActions">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
