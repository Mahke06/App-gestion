<?php $title = $title ?? 'Gestion des jeux'; ?>
<?php $isAdmin = ($_SESSION['user']['role'] ?? null) === 'Admin'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../../partials/breadcrumbs.php'; ?>
    <header class="management-heading">
        <div><h1 class="catalogue-title">Gestion des jeux</h1><p>Ajoutez, modifiez et gérez le catalogue.</p></div>
        <a class="btn btn-primary" href="/gestion/jeux/nouveau">+ Ajouter un jeu</a>
    </header>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>

    <form class="management-panel management-filters" method="get" data-auto-filters action="/gestion/jeux">
        <div class="management-field">
            <label class="form-label" for="gameSearch">Nom du jeu</label>
            <?php $searchId = 'gameSearch'; require __DIR__ . '/../../partials/search-input.php'; ?>
        </div>
        <div class="management-field">
            <label class="form-label" for="gameCategory">Catégorie</label>
            <select class="form-select" id="gameCategory" name="category">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id_category'] ?>"<?= (int)$categoryId === (int)$category['id_category'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($category['nom_category']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="management-field">
            <label class="form-label" for="gamePlatform">Plateforme</label>
            <select class="form-select" id="gamePlatform" name="platform">
                <option value="">Toutes les plateformes</option>
                <?php foreach ($platforms as $platform): ?>
                    <option value="<?= (int)$platform['id_platforme'] ?>"<?= (int)$platformId === (int)$platform['id_platforme'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="management-filter-actions">
            <?php if ($search !== '' || $categoryId || $platformId): ?><a class="btn btn-outline-secondary" href="/gestion/jeux">Effacer</a><?php endif; ?>
        </div>
    </form>

    <section class="management-panel" aria-label="Liste des jeux">
        <?php if ($products): ?>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Jeu</th><th scope="col">Catégorie</th><th scope="col">Plateforme</th><th scope="col">Prix</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php $image = ProductPresentation::image($product['img'] ?? null); ?>
                        <tr>
                            <td><div class="management-game">
                                <?php if ($image !== null): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy"><?php endif; ?>
                                <span><?= ProductPresentation::echapperHtml($product['nom_product']) ?></span>
                            </div></td>
                            <td><?= ProductPresentation::echapperHtml($product['nom_category']) ?></td>
                            <td><?= ProductPresentation::echapperHtml($product['nom_platforme']) ?></td>
                            <td class="management-price"><?= ProductPresentation::formaterPrix($product['prix']) ?></td>
                            <td>
                                <div class="management-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="/gestion/jeux/<?= (int)$product['id_product'] ?>/modifier">Modifier</a>
                                    <?php if ($isAdmin): ?>
                                        <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#deleteAction" data-delete-url="/gestion/jeux/<?= (int)$product['id_product'] ?>/supprimer" data-delete-name="<?= ProductPresentation::echapperHtml($product['nom_product']) ?>">Supprimer</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="management-pagination">
                <span><?= count($products) ?> sur <?= (int)$total ?> jeu(x)</span>
                <?php if ($pages > 1): ?>
                    <nav class="catalogue-pagination" aria-label="Pages des jeux">
                        <?php for ($number = 1; $number <= $pages; $number++): ?>
                            <?php $query = array_filter(['q' => $search, 'category' => $categoryId, 'platform' => $platformId, 'page' => $number], static fn($value) => $value !== null && $value !== ''); ?>
                            <a class="btn <?= $number === $page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="/gestion/jeux?<?= ProductPresentation::echapperHtml(http_build_query($query)) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p class="catalogue-empty">Aucun jeu ne correspond à la recherche.</p>
        <?php endif; ?>
    </section>
</main>
<?php if ($isAdmin) require __DIR__ . '/../../partials/delete-confirmation.php'; ?>
</body>
</html>