<?php $title = $title ?? 'Gestion des plateformes'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../../partials/fil-ariane.php'; ?>
    <header class="management-heading"><div><h1 class="catalogue-title">Gestion des plateformes</h1></div></header>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>

    <?php if ($editingPlatform): ?>
        <section class="management-panel management-add-panel" aria-labelledby="editPlatformTitle">
            <h2 id="editPlatformTitle">Modifier le nom</h2>
            <form class="management-inline-form" method="post" action="/gestion/platformes/<?= (int)$editingPlatform['id_platforme'] ?>/modifier">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div class="management-field">
                    <input class="form-control<?= isset($errors['nom_platforme']) ? ' is-invalid' : '' ?>" id="editPlatformName" name="nom_platforme" required pattern=".*\S.*" minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($platformName) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_platforme'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
                <a class="btn btn-outline-secondary" href="/gestion/platformes">Annuler</a>
            </form>
        </section>
    <?php else: ?>
        <section class="management-panel management-add-panel" aria-labelledby="newPlatformTitle">
            <h2 id="newPlatformTitle">Nouvelle plateforme</h2>
            <form class="management-inline-form" method="post" action="/gestion/platformes">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div class="management-field">
                    <label class="form-label" for="newPlatformName">Nom</label>
                    <input class="form-control<?= isset($errors['nom_platforme']) ? ' is-invalid' : '' ?>" id="newPlatformName" name="nom_platforme" required pattern=".*\S.*" minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($platformName) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_platforme'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">+ Ajouter</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="management-panel" aria-label="Liste des plateformes">
        <?php if ($platforms): ?>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Plateforme</th><th scope="col">Nombre de jeux</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($platforms as $platform): ?>
                        <?php $image = ProductPresentation::image($platform['img'] ?? null, 'platformes'); ?>
                        <tr>
                            <td><div class="management-game">
                                <?php if ($image !== null): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy"><?php endif; ?>
                                <span><?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?></span>
                            </div></td>
                            <td><?= (int)$platform['games_count'] ?></td>
                            <td><div class="management-actions">
                                <a class="btn btn-outline-secondary btn-sm" href="/gestion/platformes/<?= (int)$platform['id_platforme'] ?>/modifier">Modifier</a>
                                <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#deleteAction" data-delete-url="/gestion/platformes/<?= (int)$platform['id_platforme'] ?>/supprimer" data-delete-name="<?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?>"<?= (int)$platform['games_count'] > 0 ? ' disabled title="Cette plateforme contient des jeux actifs."' : '' ?>>Supprimer</button>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="catalogue-empty">Aucune plateforme n’est enregistrée.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../../partials/delete-confirmation.php'; ?>
</body>
</html>
