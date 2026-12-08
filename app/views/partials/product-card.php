<?php
$image = ProductPresentation::image($game['img']);
$url = '/product/' . (int)$game['id_product'];
?>
<article class="card game-card<?= !empty($compact) ? ' game-card-compact' : '' ?>">
    <a href="<?= $url ?>" class="game-cover" aria-label="<?= ProductPresentation::escape($game['nom_product']) ?>">
        <?php if ($image): ?>
            <img src="<?= ProductPresentation::escape($image) ?>" alt="" loading="lazy" width="240" height="300">
        <?php endif; ?>
        <?php if (!empty($compact)): ?>
            <span class="badge platform-badge"><?= ProductPresentation::escape($game['nom_platforme']) ?></span>
        <?php endif; ?>
    </a>
    <div class="card-body">
        <h3 class="game-name"><a href="<?= $url ?>"><?= ProductPresentation::escape($game['nom_product']) ?></a></h3>
        <?php if (empty($compact)): ?>
            <p class="game-platform"><?= ProductPresentation::escape($game['nom_platforme']) ?></p>
        <?php endif; ?>
        <p class="game-price"><?= ProductPresentation::price($game['prix']) ?></p>
        <?php if (empty($compact)): ?>
            <a class="btn btn-primary" href="<?= $url ?>">Voir le jeu</a>
        <?php endif; ?>
    </div>
</article>
