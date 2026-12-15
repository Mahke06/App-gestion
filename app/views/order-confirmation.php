<?php
$title = 'Commande ' . $reference;
$articleCount = array_sum(array_column($lines, 'quantity'));
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?><script src="/js/order-actions.js" defer></script></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container cart-container confirmation-container">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($title) ?></h1>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>
    <div class="confirmation-layout">
        <section class="card confirmation-panel" aria-labelledby="confirmationArticles">
            <header class="confirmation-heading">
                <h2 id="confirmationArticles">Articles</h2>
                <span><?= (int)$articleCount ?> article<?= $articleCount > 1 ? 's' : '' ?></span>
            </header>
            <ul class="confirmation-products">
                <?php foreach ($lines as $line): ?>
                    <?php $image = ProductPresentation::productImage($line['img']); ?>
                    <li class="confirmation-product">
                        <a class="confirmation-cover" href="/product/<?= (int)$line['id_product'] ?>" aria-label="<?= ProductPresentation::echapperHtml($line['nom_product']) ?>">
                            <?php if ($image): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" width="72" height="92"><?php endif; ?>
                        </a>
                        <div class="confirmation-info">
                            <a class="confirmation-name" href="/product/<?= (int)$line['id_product'] ?>"><?= ProductPresentation::echapperHtml($line['nom_product']) ?></a>
                            <span class="badge confirmation-platform"><?= ProductPresentation::echapperHtml($line['nom_platforme']) ?></span>
                            <?php if (!$line['disponible']): ?><span class="text-muted">Indisponible à la vente</span><?php endif; ?>
                            <?php if ($order['statut'] === 'En attente' && $line['disponible'] && (int)$line['quantity'] > (int)$line['stock']): ?><span class="text-danger">Stock disponible : <?= (int)$line['stock'] ?>. Modifiez la commande.</span><?php endif; ?>
                            <span class="confirmation-unit"><?= (int)$line['quantity'] ?> × <?= ProductPresentation::formaterPrix($line['prix']) ?></span>
                        </div>
                        <strong class="confirmation-amount"><?= ProductPresentation::formaterPrix($line['subtotal']) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <aside class="card confirmation-panel confirmation-summary" aria-labelledby="confirmationSummary">
            <div class="confirmation-heading">
                <h2 id="confirmationSummary">Récapitulatif</h2>
                <span class="confirmation-status<?= $order['statut'] === 'Payée' ? ' is-paid' : ($order['statut'] === 'Annulée' ? ' is-cancelled' : ($order['statut'] === 'En retard' ? ' is-overdue' : '')) ?>"><?= ProductPresentation::echapperHtml($order['statut']) ?></span>
            </div>
            <div class="confirmation-subtotal"><span>Articles</span><span><?= (int)$articleCount ?></span></div>
            <p class="confirmation-total"><span>Total</span><strong><?= ProductPresentation::formaterPrix($total) ?></strong></p>
            <?php if ($order['statut'] === 'En attente' && $canPay): ?>
                <p class="cart-delivery-note">Après paiement, les jeux seront accessibles dans votre bibliothèque.</p>
            <?php endif; ?>
            <?php if ($order['statut'] === 'En attente'): ?>
                <div class="confirmation-actions">
                    <div class="confirmation-secondary-actions">
                        <a href="/orders/<?= (int)$order['id_order'] ?>/edit" class="btn btn-outline-secondary">Modifier</a>
                        <form method="post" action="/orders/<?= (int)$order['id_order'] ?>/cancel" data-confirm-order="cancel">
                            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="confirmation" value="1">
                            <button class="btn btn-outline-danger" type="submit">Annuler</button>
                        </form>
                    </div>
                    <?php if ($canPay): ?>
                        <form method="post" action="/orders/<?= (int)$order['id_order'] ?>/pay" data-confirm-order="pay" data-checkout data-network-resilience-custom="1">
                            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="confirmation" value="1">
                            <button class="btn btn-primary" type="submit" data-checkout-button>Payer</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <a class="confirmation-orders-link" href="/orders">Toutes les commandes</a>
        </aside>
    </div>
    <section class="card confirmation-panel order-status-history" aria-labelledby="orderStatusHistoryTitle">
        <header class="confirmation-heading">
            <h2 id="orderStatusHistoryTitle">Historique des statuts</h2>
        </header>
        <?php if ($statusHistory): ?>
            <ol class="order-status-history-list">
                <?php foreach ($statusHistory as $entry): ?>
                    <?php
                    $changedAt = (new DateTimeImmutable($entry['changed_at'], new DateTimeZone('UTC')))
                        ->setTimezone(new DateTimeZone('Indian/Antananarivo'))
                        ->format('d/m/Y H:i:s');
                    ?>
                    <li>
                        <strong>
                            <?php if ($entry['ancien_statut'] === null): ?>
                                Commande créée — <?= ProductPresentation::echapperHtml($entry['nouveau_statut']) ?>
                            <?php else: ?>
                                <?= ProductPresentation::echapperHtml($entry['ancien_statut']) ?>
                                → <?= ProductPresentation::echapperHtml($entry['nouveau_statut']) ?>
                            <?php endif; ?>
                        </strong>
                        <span><?= ProductPresentation::echapperHtml($changedAt) ?> · <?= ProductPresentation::echapperHtml($entry['utilisateur']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p class="mb-0 text-muted">Aucun changement de statut enregistré.</p>
        <?php endif; ?>
    </section>
</main>
<div class="modal fade order-modal" id="orderActionConfirmation" tabindex="-1" aria-labelledby="orderActionTitle" aria-hidden="true" data-reference="<?= ProductPresentation::echapperHtml($reference) ?>" data-total="<?= ProductPresentation::echapperHtml(ProductPresentation::formaterPrix($total)) ?>">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title" id="orderActionTitle"></h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
            <div class="modal-body"><p class="mb-0" id="orderActionMessage"></p></div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Retour</button>
                <button class="btn btn-primary" type="button" id="orderActionConfirm">Confirmer</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
