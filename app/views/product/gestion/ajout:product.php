<?php
$editing = isset($product['id_product']);
$title = $title ?? ($editing ? 'Modifier le jeu' : 'Ajouter un jeu');
$action = $editing ? '/gestion/jeux/' . (int)$product['id_product'] . '/modifier' : '/gestion/jeux';
$image = ProductPresentation::productImage($product['img'] ?? null);
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../../partials/fil-ariane.php'; ?>
    <a class="catalogue-back" href="/gestion/jeux">‹ Retour à la gestion des jeux</a>
    <section class="management-panel management-form-panel">
        <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($title) ?></h1>
        <?php if ($errors): ?><div class="alert alert-danger" role="alert">Corrigez les champs signalés puis réessayez.</div><?php endif; ?>
        <form class="management-form" method="post" action="<?= $action ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
            <div class="management-form-grid">
                <div class="management-field">
                    <label class="form-label" for="productName">Nom du jeu</label>
                    <input class="form-control<?= isset($errors['nom_product']) ? ' is-invalid' : '' ?>" id="productName" name="nom_product" required pattern=".*\S.*" minlength="2" maxlength="150" value="<?= ProductPresentation::echapperHtml($product['nom_product'] ?? '') ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_product'] ?? '') ?></div>
                </div>
                <div class="management-field">
                    <label class="form-label" for="productPrice">Prix (Ar)</label>
                    <input class="form-control<?= isset($errors['prix']) ? ' is-invalid' : '' ?>" id="productPrice" name="prix" type="number" min="0.01" step="0.01" required value="<?= ProductPresentation::echapperHtml($product['prix'] ?? '') ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['prix'] ?? '') ?></div>
                </div>
                <div class="management-field">
                    <label class="form-label" for="productCategory">Catégorie</label>
                    <select class="form-select<?= isset($errors['id_category']) ? ' is-invalid' : '' ?>" id="productCategory" name="id_category" required>
                        <option value="">Sélectionner...</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category['id_category'] ?>"<?= (string)($product['id_category'] ?? '') === (string)$category['id_category'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($category['nom_category']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['id_category'] ?? '') ?></div>
                </div>
                <div class="management-field">
                    <label class="form-label" for="productPlatform">Plateforme</label>
                    <select class="form-select<?= isset($errors['id_platforme']) ? ' is-invalid' : '' ?>" id="productPlatform" name="id_platforme" required>
                        <option value="">Sélectionner...</option>
                        <?php foreach ($platforms as $platform): ?>
                            <option value="<?= (int)$platform['id_platforme'] ?>"<?= (string)($product['id_platforme'] ?? '') === (string)$platform['id_platforme'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['id_platforme'] ?? '') ?></div>
                </div>
                <div class="management-field">
                    <label class="form-label" for="productStock"><?= $editing ? 'Quantité à ajouter' : 'Stock initial' ?></label>
                    <?php if ($editing): ?><p class="form-text">Stock actuel : <?= (int)$product['stock'] ?></p><?php endif; ?>
                    <input class="form-control<?= isset($errors['stock']) ? ' is-invalid' : '' ?>" id="productStock" name="<?= $editing ? 'stock_ajout' : 'stock' ?>" type="number" min="0" max="<?= StockRepository::MAX ?>" step="1" required value="<?= ProductPresentation::echapperHtml($editing ? ($product['stock_ajout'] ?? 0) : ($product['stock'] ?? 0)) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['stock'] ?? '') ?></div>
                </div>
                <div class="management-field management-field-wide">
                    <label class="form-label" for="productDescription">Description</label>
                    <textarea class="form-control<?= isset($errors['description_product']) ? ' is-invalid' : '' ?>" id="productDescription" name="description_product" rows="5" maxlength="2000"><?= ProductPresentation::echapperHtml($product['description_product'] ?? '') ?></textarea>
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['description_product'] ?? '') ?></div>
                </div>
                <div class="management-field management-image-field">
                    <label class="form-label" for="productImage">Image du jeu</label>
                    <?php if ($image !== null): ?><img class="management-image-preview" src="<?= ProductPresentation::echapperHtml($image) ?>" alt="Image actuelle du jeu"><?php else: ?><div class="management-image-preview management-image-empty" aria-hidden="true"></div><?php endif; ?>
                    <input class="form-control<?= isset($errors['img']) ? ' is-invalid' : '' ?>" id="productImage" name="img" type="file" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPG, PNG ou WebP, 5 Mo maximum. Facultatif.</div>
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['img'] ?? '') ?></div>
                </div>
            </div>
            <div class="management-form-actions">
                <a class="btn btn-outline-secondary" href="/gestion/jeux">Annuler</a>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
