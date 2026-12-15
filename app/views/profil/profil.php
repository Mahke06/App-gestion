<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?><script src="/js/profile.js" defer></script><script src="/js/password-byte-limit.js" defer></script></head>
<body class="auth-page catalogue-page profile-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container profile-container">
    <?php require __DIR__ . '/../partials/fil-ariane.php'; ?>
    <h1 class="catalogue-title profile-title">Mon profil</h1>
    <?php if (!empty($notice)): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>

    <section class="profile-summary<?= $isStaff ? ' profile-summary-staff' : '' ?>" aria-label="Résumé du profil">
        <div class="profile-avatar" aria-hidden="true">
            <svg viewBox="0 0 100 100" focusable="false">
                <circle cx="50" cy="34" r="16"></circle>
                <path d="M18 83c3-17 16-27 32-27s29 10 32 27v4H18z"></path>
            </svg>
        </div>
        <div class="profile-identity">
            <h2><?= ProductPresentation::echapperHtml($user['nom_user']) ?></h2>
            <p><?= ProductPresentation::echapperHtml($user['email']) ?></p>
            <span class="profile-role"><?= ProductPresentation::echapperHtml($user['role']) ?></span>
        </div>
        <?php if (!$isStaff): ?>
        <div class="profile-game-count">
            <span class="profile-game-icon" aria-hidden="true">♧</span>
            <strong><?= (int)$nombre_jeux_achetes ?></strong>
            <span>Jeu<?= $nombre_jeux_achetes === 1 ? '' : 'x' ?> acheté<?= $nombre_jeux_achetes === 1 ? '' : 's' ?></span>
        </div>
        <?php endif; ?>
    </section>

    <div class="profile-columns">
        <section class="profile-panel profile-personal">
            <h2>Informations personnelles</h2>
            <dl>
                <div><dt>Nom d’utilisateur</dt><dd><?= ProductPresentation::echapperHtml($user['nom_user']) ?></dd></div>
                <div><dt>E-mail</dt><dd><?= ProductPresentation::echapperHtml($user['email']) ?></dd></div>
                <div><dt>Type de compte</dt><dd><?= ProductPresentation::echapperHtml($user['role']) ?></dd></div>
            </dl>
            <div class="profile-actions">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#profileSettings">Modifier les paramètres</button>
                <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#logoutConfirmation">Se déconnecter</button>
            </div>
        </section>

        <?php if ($isStaff): ?>
            <?php $formatDate = static fn($date) => (new DateTimeImmutable($date, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i'); ?>
            <section class="profile-panel profile-recent">
                <div class="profile-panel-heading">
                    <h2>Commandes récentes</h2>
                    <a href="/orders">Voir tout</a>
                </div>
                <?php if ($recentOrders): ?>
                    <ul class="profile-purchase-list">
                        <?php foreach ($recentOrders as $order): ?>
                            <li>
                                <a class="profile-order-entry" href="/orders/<?= (int)$order['id_order'] ?>">
                                    <span class="profile-purchase-info">
                                        <strong>CMD-<?= str_pad((string)$order['id_order'], 5, '0', STR_PAD_LEFT) ?></strong>
                                        <span><?= ProductPresentation::echapperHtml($order['nom_customer']) ?> · <?= ProductPresentation::echapperHtml($order['statut']) ?></span>
                                        <span><?= ProductPresentation::echapperHtml($formatDate($order['date_creation'])) ?></span>
                                    </span>
                                    <strong class="profile-order-total"><?= ProductPresentation::formaterPrix($order['total']) ?></strong>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="profile-no-purchases">Aucune commande pour le moment.</p>
                <?php endif; ?>
            </section>
            <section class="profile-panel profile-staff-activity">
                <div class="profile-panel-heading"><h2>Activité récente</h2></div>
                <?php if ($recentActivity): ?>
                    <div class="table-responsive">
                        <table class="table orders-table profile-activity-table">
                            <thead><tr><th scope="col">Date</th><th scope="col">Action</th><th scope="col">Utilisateur</th><th scope="col">Commentaire</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentActivity as $activity): ?>
                                    <tr>
                                        <td><?= ProductPresentation::echapperHtml($formatDate($activity['date_creation'])) ?></td>
                                        <td><?= ProductPresentation::echapperHtml($activity['activite']) ?></td>
                                        <td><?= ProductPresentation::echapperHtml($activity['nom_user']) ?></td>
                                        <td><?= ProductPresentation::echapperHtml(mb_strimwidth((string)($activity['commentaire'] ?? '—'), 0, 120, '…')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="profile-no-purchases">Aucune activité pour le moment.</p>
                <?php endif; ?>
            </section>
        <?php else: ?>
        <section class="profile-panel profile-recent">
            <div class="profile-panel-heading">
                <h2>Achats récents</h2>
                <a href="/orders">Voir tout  </a>
            </div>
            <?php if ($achats_recents): ?>
                <ul class="profile-purchase-list">
                    <?php foreach ($achats_recents as $purchase): ?>
                        <?php $image = ProductPresentation::productImage($purchase['img']); ?>
                        <li>
                            <a class="profile-order-entry" href="/orders/<?= (int)$purchase['id_order'] ?>">
                                <span class="profile-purchase-image">
                                    <?php if ($image): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy"><?php endif; ?>
                                </span>
                                <span class="profile-purchase-info">
                                    <strong><?= ProductPresentation::echapperHtml($purchase['first_game'] ?? 'Commande sans article') ?></strong>
                                    <?php $others = max(0, (int)$purchase['games_count'] - 1); ?>
                                    <?php if ($others): ?><span>+ <?= $others ?> autre<?= $others > 1 ? 's' : '' ?> jeu<?= $others > 1 ? 'x' : '' ?></span><?php endif; ?>
                                    <span>CMD-<?= str_pad((string)$purchase['id_order'], 5, '0', STR_PAD_LEFT) ?></span>
                                </span>
                                <strong class="profile-order-total"><?= ProductPresentation::formaterPrix($purchase['total']) ?></strong>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="profile-no-purchases">Aucun achat pour le moment.</p>
            <?php endif; ?>
        </section>

        <section class="profile-panel profile-library">
            <div class="profile-panel-heading">
                <h2>Bibliothèque</h2>
                <a href="/bibliotheque">Voir tout  </a>
            </div>
            <?php if ($jeux_recents): ?>
                <div class="profile-library-grid">
                    <?php $libraryMode = true; $compact = false; ?>
                    <?php foreach ($jeux_recents as $game): ?>
                        <?php require __DIR__ . '/../partials/product-card.php'; ?>
                    <?php endforeach; ?>
                    <?php unset($libraryMode); ?>
                </div>
            <?php else: ?>
                <p class="profile-no-purchases">Aucun jeu acheté pour le moment.</p>
            <?php endif; ?>
        </section>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/settings-modal.php'; ?>
</body>
</html>
