<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page profile-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container profile-container">
    <h1 class="catalogue-title profile-title">Mon profil</h1>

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
            <dl>
                <div>
                    <dt>Nom d’utilisateur</dt>
                    <dd><?= ProductPresentation::echapperHtml($user['nom_user']) ?></dd>
                </div>
                <div>
                    <dt>E-mail</dt>
                    <dd><?= ProductPresentation::echapperHtml($user['email']) ?></dd>
                </div>
                <div>
                    <dt>Type de compte</dt>
                    <dd><?= ProductPresentation::echapperHtml($user['role']) ?></dd>
                </div>
            </dl>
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
                            <a class="profile-purchase-image" href="/product/<?= (int)$purchase['id_product'] ?>" aria-hidden="true" tabindex="-1">
                                <?php if ($image): ?>
                                    <img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy">
                                <?php endif; ?>
                            </a>
                            <div class="profile-purchase-info">
                                <a href="/product/<?= (int)$purchase['id_product'] ?>"><?= ProductPresentation::echapperHtml($purchase['nom_product']) ?></a>
                                <span>Commande CMD-<?= str_pad((string)$purchase['id_order'], 5, '0', STR_PAD_LEFT) ?></span>
                            </div>
                            <a class="btn btn-primary profile-purchase-action" href="/product/<?= (int)$purchase['id_product'] ?>">Voir</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="profile-no-purchases">Aucun achat pour le moment.</p>
            <?php endif; ?>
        </section>

        <section class="profile-panel profile-security">
            <h2>Sécurité et bibliothèque</h2>
            <a class="profile-library-link" href="/orders">
                <span>
                    <strong>Ma bibliothèque</strong>
                    <small>Retrouvez vos jeux et commandes</small>
                </span>
                <span aria-hidden="true">→</span>
            </a>
            <form method="post" action="/logout" class="profile-logout">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <button class="btn btn-outline-secondary" type="submit">Se déconnecter</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>
