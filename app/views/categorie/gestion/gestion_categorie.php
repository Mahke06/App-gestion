<?php
$title = $title ?? 'Gestion des catégories';
$isAdmin = ($_SESSION['user']['role'] ?? null) === 'Admin';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../../partials/navigation.php'; ?>
<main class="catalogue-container">
    <header class="management-heading"><div><h1 class="catalogue-title">Gestion des catégories</h1></div></header>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>

    <?php if ($editingCategory): ?>
        <section class="management-panel management-add-panel" aria-labelledby="editCategoryTitle">
            <h2 id="editCategoryTitle">Modifier la catégorie</h2>
            <form class="management-inline-form" method="post" action="/gestion/categories/<?= (int)$editingCategory['id_category'] ?>/modifier">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div class="management-field">
                    <label class="visually-hidden" for="editCategoryName">Nom de catégorie</label>
                    <input class="form-control<?= isset($errors['nom_category']) ? ' is-invalid' : '' ?>" id="editCategoryName" name="nom_category" required minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($categoryName) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_category'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
                <a class="btn btn-outline-secondary" href="/gestion/categories">Annuler</a>
            </form>
        </section>
    <?php else: ?>
        <?php require __DIR__ . '/ajouter_categorie.php'; ?>
    <?php endif; ?>

    <section class="management-panel" aria-label="Liste des catégories">
        <?php if ($categories): ?>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Catégorie</th><th scope="col">Nombre de jeux</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= ProductPresentation::echapperHtml($category['nom_category']) ?></td>
                            <td><?= (int)$category['games_count'] ?></td>
                            <td>
                                <div class="management-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="/gestion/categories/<?= (int)$category['id_category'] ?>/modifier">Modifier</a>
                                    <?php if ($isAdmin): ?>
                                        <form method="post" action="/gestion/categories/<?= (int)$category['id_category'] ?>/supprimer" onsubmit="return confirm('Supprimer définitivement cette catégorie ? Cette action est irréversible.')">
                                            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                                            <button class="btn btn-outline-danger btn-sm" type="submit"<?= (int)$category['games_count'] > 0 ? ' disabled title="Cette catégorie contient des jeux."' : '' ?>>Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="catalogue-empty">Aucune catégorie n’est enregistrée.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>