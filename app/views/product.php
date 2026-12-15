<?php
$title = $product['nom_product'];
$image = ProductPresentation::productImage($product['img']);
$canPurchase = ($_SESSION['user']['role'] ?? null) === 'Utilisateur' && empty($unavailable);
$isVisitor = empty($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container product-container">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <a class="catalogue-back" href="/games">‹ Retour au catalogue</a>
    <article>
        <div class="product-overview">
            <div class="product-cover">
                <?php if ($image): ?>
                    <img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="<?= ProductPresentation::echapperHtml($product['nom_product']) ?>" width="360" height="450">
                <?php endif; ?>
            </div>
            <div class="product-summary">
                <a class="product-category" href="/games?category=<?= (int)$product['id_category'] ?>"><?= ProductPresentation::echapperHtml($product['nom_category']) ?></a>
                <h1><?= ProductPresentation::echapperHtml($product['nom_product']) ?></h1>
                <dl class="product-facts">
                    <div><dt>Plateforme</dt><dd><?= ProductPresentation::echapperHtml($product['nom_platforme']) ?></dd></div>
                    <div><dt>Catégorie</dt><dd><?= ProductPresentation::echapperHtml($product['nom_category']) ?></dd></div>
                </dl>
                <p class="product-price"><?= ProductPresentation::formaterPrix($product['prix']) ?></p>
                <?php if (!empty($unavailable)): ?><p class="text-muted">Indisponible à la vente</p><?php endif; ?>
                <?php if (empty($unavailable) && (int)$product['stock'] === 0): ?>
                    <button class="btn btn-outline-secondary product-cart-form" type="button" disabled>Rupture de stock</button>
                <?php elseif ($canPurchase): ?>
                    <form class="product-cart-form" method="post" action="/cart/add" data-network-resilience-custom="1">
                        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id_product'] ?>">
                        <button class="btn btn-primary" type="submit">Ajouter au panier</button>
                    </form>
                <?php elseif ($isVisitor): ?>
                    <a class="btn btn-outline-secondary product-cart-form" href="/login">Acheter</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="product-description">
            <h2>Présentation</h2>
            <?php $description = trim((string)($product['description_product'] ?? '')); ?>
            <?php if ($description !== ''): ?>
                <?php foreach (preg_split('/\R\s*\R/u', $description) as $paragraph): ?>
                    <p><?= nl2br(ProductPresentation::echapperHtml($paragraph), false) ?></p>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucune description disponible.</p>
            <?php endif; ?>
        </div>
    </article>
</main>
</body>
</html>
