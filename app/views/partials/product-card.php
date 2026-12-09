<?php
$image = ProductPresentation::image($game['img']);
$url = '/product/' . (int)$game['id_product'];
$canPurchase = ($_SESSION['user']['role'] ?? null) === 'Utilisateur';
$isVisitor = empty($_SESSION['user']);
?>
<article class="card game-card<?= !empty($compact) ? ' game-card-compact' : '' ?>">
    <a href="<?= $url ?>" class="game-cover" aria-label="<?= ProductPresentation::echapperHtml($game['nom_product']) ?>">
        <?php if ($image): ?>
            <img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy" width="240" height="300">
        <?php endif; ?>
        <?php if (!empty($compact)): ?>
            <span class="badge platform-badge"><?= ProductPresentation::echapperHtml($game['nom_platforme']) ?></span>
        <?php endif; ?>
    </a>
    <div class="card-body">
        <h3 class="game-name"><a href="<?= $url ?>"><?= ProductPresentation::echapperHtml($game['nom_product']) ?></a></h3>
        <?php if (empty($compact)): ?>
            <p class="game-platform"><?= ProductPresentation::echapperHtml($game['nom_platforme']) ?></p>
        <?php endif; ?>
        <?php if (empty($libraryMode)): ?><p class="game-price"><?= ProductPresentation::formaterPrix($game['prix']) ?></p><?php endif; ?>
        <?php if (empty($compact)): ?>
            <?php if (!empty($libraryMode)): ?>
                <a class="btn btn-primary" href="<?= $url ?>">Voir le jeu</a>
            <?php elseif ($canPurchase): ?>
            <form method="post" action="/cart/add">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="product_id" value="<?= (int)$game['id_product'] ?>">
                <button class="btn btn-primary" type="submit">Ajouter au panier</button>
            </form>
            <?php elseif ($isVisitor): ?>
                <a class="btn btn-outline-secondary" href="/login">Acheter</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</article>
