<?php $title = 'Clients'; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <div class="catalogue-section-heading"><h1 class="catalogue-title">Clients <span class="catalogue-count">(<?= (int)$total ?>)</span></h1><a class="btn btn-primary" href="/customers/new">Ajouter un client</a></div>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>
    <?php if ($customers): ?>
        <div class="table-responsive orders-panel"><table class="table orders-table">
            <thead><tr><th scope="col">Nom</th><th scope="col">Email du compte</th><th scope="col">Commandes</th><th scope="col">Actions</th></tr></thead>
            <tbody><?php foreach ($customers as $customer): ?><tr>
                <td><?= ProductPresentation::echapperHtml($customer['nom_customer']) ?></td>
                <td class="order-customer"><?= ProductPresentation::echapperHtml($customer['email']) ?></td>
                <td><?= (int)$customer['orders_count'] ?></td>
                <td><div class="customer-actions">
                    <a class="btn btn-outline-secondary" href="/customers/<?= (int)$customer['id_customer'] ?>">Détail</a>
                    <a class="btn btn-outline-secondary" href="/customers/<?= (int)$customer['id_customer'] ?>/edit">Modifier</a>
                    <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteAction" data-delete-url="/customers/<?= (int)$customer['id_customer'] ?>/delete" data-delete-name="<?= ProductPresentation::echapperHtml($customer['nom_customer']) ?>"<?= $customer['orders_count'] ? ' disabled title="Ce client possède des commandes."' : '' ?>>Supprimer</button>
                </div></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
        <?php if ($pages > 1): ?><nav class="catalogue-pagination" aria-label="Pages des clients"><?php for ($number=1; $number<=$pages; $number++): ?><a class="btn <?= $number===$page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="/customers?page=<?= $number ?>"<?= $number===$page ? ' aria-current="page"' : '' ?>><?= $number ?></a><?php endfor; ?></nav><?php endif; ?>
    <?php else: ?><p class="catalogue-empty">Aucun client pour le moment.</p><?php endif; ?>
</main>
<?php require __DIR__ . '/partials/delete-confirmation.php'; ?>
</body></html>
