<?php
$image = Helper::productImage($game['img']);
$url = '/product/' . (int)$game['id_product'];
$canPurchase = ($_SESSION['user']['role'] ?? null) === 'Utilisateur';
$isVisitor = empty($_SESSION['user']);
?>
<article class="card game-card<?= !empty($compact) ? ' game-card-compact' : '' ?>">
    <a href="<?= $url ?>" class="game-cover" aria-label="<?= Helper::e($game['nom_product']) ?>">
        <?php if ($image): ?>
            <img src="<?= Helper::e($image) ?>" alt="" loading="lazy" width="240" height="300">
        <?php endif; ?>
        <span class="badge platform-badge"><?= Helper::e($game['nom_platforme']) ?></span>
    </a>
    <div class="card-body">
        <h3 class="game-name"><a href="<?= $url ?>"><?= Helper::e($game['nom_product']) ?></a></h3>
        <?php if (empty($libraryMode)): ?><p class="game-price"><?= Helper::prix($game['prix']) ?></p><?php endif; ?>
        <?php if (empty($compact)): ?>
            <?php if (!empty($libraryMode)): ?>
                <a class="btn btn-primary" href="<?= $url ?>">Voir le jeu</a>
            <?php elseif ((int)($game['stock'] ?? 0) === 0): ?>
                <button class="btn btn-outline-secondary" type="button" disabled>Rupture de stock</button>
            <?php elseif ($canPurchase): ?>
            <form method="post" action="/cart/add" data-network-resilience-custom="1">
                <input type="hidden" name="csrf_token" value="<?= Helper::e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="product_id" value="<?= (int)$game['id_product'] ?>">
                <button class="btn btn-primary" type="submit">Ajouter au panier</button>
            </form>
            <?php elseif ($isVisitor): ?>
                <a class="btn btn-outline-secondary" href="/login">Acheter</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</article>
