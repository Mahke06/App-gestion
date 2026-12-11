<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page profile-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container profile-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <h1 class="catalogue-title profile-title">Mon profil</h1>
    <?php if (!empty($notice)): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>
    <?php if (!empty($profileErrors['_global']) || !empty($passwordErrors['_global'])): ?>
        <div class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($profileErrors['_global'] ?? $passwordErrors['_global']) ?></div>
    <?php endif; ?>

    <section class="profile-summary" aria-label="Résumé du profil">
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
        <div class="profile-game-count">
            <span class="profile-game-icon" aria-hidden="true">♧</span>
            <strong><?= (int)$nombre_jeux_achetes ?></strong>
            <span>Jeu<?= $nombre_jeux_achetes === 1 ? '' : 'x' ?> acheté<?= $nombre_jeux_achetes === 1 ? '' : 's' ?></span>
        </div>
    </section>

    <div class="profile-columns">
        <section class="profile-panel profile-personal">
            <h2>Informations personnelles</h2>
            <form class="profile-edit-form" method="post" action="/profil/modifier">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div>
                    <label class="form-label" for="profileName">Nom d’utilisateur</label>
                    <input class="form-control<?= isset($profileErrors['nom_user']) ? ' is-invalid' : '' ?>" id="profileName" name="nom_user" required minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($user['nom_user']) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($profileErrors['nom_user'] ?? '') ?></div>
                </div>
                <div>
                    <label class="form-label" for="profileEmail">E-mail</label>
                    <input class="form-control<?= isset($profileErrors['email']) ? ' is-invalid' : '' ?>" id="profileEmail" name="email" type="email" required maxlength="254" value="<?= ProductPresentation::echapperHtml($user['email']) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($profileErrors['email'] ?? '') ?></div>
                </div>
                <p class="profile-account-role"><span>Type de compte</span><strong><?= ProductPresentation::echapperHtml($user['role']) ?></strong></p>
                <button class="btn btn-primary" type="submit">Enregistrer mes informations</button>
            </form>
            <form method="post" action="/logout" class="profile-logout">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <button class="btn btn-outline-secondary" type="submit">Se déconnecter</button>
            </form>
        </section>

        <section class="profile-panel profile-password">
            <h2>Changer le mot de passe</h2>
            <form class="profile-edit-form" method="post" action="/profil/mot-de-passe">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div>
                    <label class="form-label" for="oldPassword">Mot de passe actuel</label>
                    <input class="form-control<?= isset($passwordErrors['ancien_mot_de_passe']) ? ' is-invalid' : '' ?>" id="oldPassword" name="ancien_mot_de_passe" type="password" autocomplete="current-password" required>
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($passwordErrors['ancien_mot_de_passe'] ?? '') ?></div>
                </div>
                <div>
                    <label class="form-label" for="newPassword">Nouveau mot de passe</label>
                    <input class="form-control<?= isset($passwordErrors['nouveau_mot_de_passe']) ? ' is-invalid' : '' ?>" id="newPassword" name="nouveau_mot_de_passe" type="password" autocomplete="new-password" required minlength="8" maxlength="72">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($passwordErrors['nouveau_mot_de_passe'] ?? '') ?></div>
                </div>
                <div>
                    <label class="form-label" for="confirmPassword">Confirmer le nouveau mot de passe</label>
                    <input class="form-control<?= isset($passwordErrors['confirmation_mot_de_passe']) ? ' is-invalid' : '' ?>" id="confirmPassword" name="confirmation_mot_de_passe" type="password" autocomplete="new-password" required minlength="8" maxlength="72">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($passwordErrors['confirmation_mot_de_passe'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Modifier le mot de passe</button>
            </form>
        </section>

        <section class="profile-panel profile-recent">
            <div class="profile-panel-heading">
                <h2>Achats récents</h2>
                <a href="/orders">Voir tout <span aria-hidden="true">→</span></a>
            </div>
            <?php if ($achats_recents): ?>
                <ul class="profile-purchase-list">
                    <?php foreach ($achats_recents as $purchase): ?>
                        <?php $image = ProductPresentation::image($purchase['img']); ?>
                        <li>
                            <a class="profile-order-entry" href="/orders?order=<?= (int)$purchase['id_order'] ?>">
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
                <a href="/bibliotheque">Voir tout <span aria-hidden="true">→</span></a>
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
    </div>
</main>
</body>
</html>
