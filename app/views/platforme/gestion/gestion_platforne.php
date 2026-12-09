<?php $title = $title ?? 'Gestion des plateformes'; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../../partials/navigation.php'; ?>
<main class="catalogue-container">
    <header class="management-heading"><div><h1 class="catalogue-title">Gestion des plateformes</h1><p>Consultez et modifiez les plateformes du catalogue.</p></div></header>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>

    <?php if ($editingPlatform): ?>
        <section class="management-panel management-add-panel" aria-labelledby="editPlatformTitle">
            <h2 id="editPlatformTitle">Modifier la plateforme</h2>
            <form class="management-inline-form" method="post" action="/gestion/platformes/<?= (int)$editingPlatform['id_platforme'] ?>/modifier">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div class="management-field">
                    <label class="visually-hidden" for="editPlatformName">Nom de plateforme</label>
                    <input class="form-control<?= isset($errors['nom_platforme']) ? ' is-invalid' : '' ?>" id="editPlatformName" name="nom_platforme" required minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($platformName) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_platforme'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
                <a class="btn btn-outline-secondary" href="/gestion/platformes">Annuler</a>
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
                        <?php $image = ProductPresentation::image($platform['img'] ?? null); ?>
                        <tr>
                            <td><div class="management-game">
                                <?php if ($image !== null): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" loading="lazy"><?php endif; ?>
                                <span><?= ProductPresentation::echapperHtml($platform['nom_platforme']) ?></span>
                            </div></td>
                            <td><?= (int)$platform['games_count'] ?></td>
                            <td><a class="btn btn-outline-secondary btn-sm" href="/gestion/platformes/<?= (int)$platform['id_platforme'] ?>/modifier">Modifier</a></td>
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
</body>
</html>