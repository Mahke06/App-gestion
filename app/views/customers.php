<?php $title = 'Clients'; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?><script src="/js/customers.js" defer></script></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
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
                    <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteCustomer" data-customer-id="<?= (int)$customer['id_customer'] ?>" data-customer-name="<?= ProductPresentation::echapperHtml($customer['nom_customer']) ?>"<?= $customer['orders_count'] ? ' disabled title="Ce client possède des commandes."' : '' ?>>Supprimer</button>
                </div></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
        <?php if ($pages > 1): ?><nav class="catalogue-pagination" aria-label="Pages des clients"><?php for ($number=1; $number<=$pages; $number++): ?><a class="btn <?= $number===$page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="/customers?page=<?= $number ?>"<?= $number===$page ? ' aria-current="page"' : '' ?>><?= $number ?></a><?php endfor; ?></nav><?php endif; ?>
    <?php else: ?><p class="catalogue-empty">Aucun client pour le moment.</p><?php endif; ?>
</main>
<div class="modal fade order-modal" id="deleteCustomer" tabindex="-1" aria-labelledby="deleteCustomerTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h2 class="modal-title" id="deleteCustomerTitle">Supprimer le client ?</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
    <div class="modal-body"><p id="deleteCustomerName"></p></div>
    <div class="modal-footer"><button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Annuler</button><form id="deleteCustomerForm" method="post">
        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>"><input type="hidden" name="confirm" value="1">
        <button class="btn btn-danger" type="submit">Supprimer</button>
    </form></div>
</div></div></div>
</body></html>
