<?php
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produits</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <script src="/js/bootstrap.min.js" defer></script>
</head>
<body>
<main class="container py-4">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <h1 class="text-center mb-4">Nos produits</h1>

    <?php if (empty($produits)): ?>
        <p class="text-center">Aucun produit disponible pour le moment.</p>
    <?php else: ?>
        <div id="produits-carousel" class="carousel slide" data-bs-ride="carousel">
            <?php if (count($produits) > 1): ?>
                <div class="carousel-indicators">
                    <?php foreach ($produits as $index => $produit): ?>
                        <button type="button" data-bs-target="#produits-carousel"
                        data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-label="Produit <?= $index + 1 ?>"
                        <?= $index === 0 ? 'aria-current="true"' : '' ?>></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="carousel-inner">
                <?php foreach ($produits as $index => $produit): ?>
                    <?php
                    $image = trim((string)($produit['img'] ?? ''));
                    $image = $image !== '' ? $image : $placeholder;
                    ?>
                    <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>">
                        <div class="ratio ratio-16x9">
                            <img src="<?= $escape($image) ?>"
                                 class="d-block w-100 h-100 object-fit-cover"
                                 alt="<?= $escape($produit['nom_product']) ?>">
                        </div>
                        <div class="text-center py-3">
                            <h2 class="h4 mb-1"><?= $escape($produit['nom_product']) ?></h2>
                            <p class="fw-bold mb-0"><?= $escape(number_format((float)$produit['prix'], 2, ',', ' ')) ?> €</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($produits) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#produits-carousel" data-bs-slide="prev" aria-label="Produit précédent">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#produits-carousel" data-bs-slide="next" aria-label="Produit suivant">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
