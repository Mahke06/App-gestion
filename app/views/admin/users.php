<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <header class="management-heading">
        <h1 class="catalogue-title">Gestion des comptes</h1>
        <a class="btn btn-primary" href="/gestion/comptes/nouveau">+ Ajouter un compte</a>
    </header>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>
    <form class="management-panel management-filters" method="get" action="/gestion/comptes" data-auto-filters>
        <div class="management-field"><label class="form-label" for="accountSearch">Nom ou e-mail</label><input class="form-control" id="accountSearch" name="q" type="search" value="<?= ProductPresentation::echapperHtml($search) ?>"></div>
        <div class="management-field"><label class="form-label" for="accountRole">Rôle</label><select class="form-select" id="accountRole" name="role"><option value="">Tous les rôles</option>
            <?php foreach ($roles as $role): ?><option value="<?= (int)$role['id_role'] ?>"<?= $roleId === (int)$role['id_role'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($role['libelle']) ?></option><?php endforeach; ?>
        </select></div>
    </form>
    <section class="management-panel" aria-label="Liste des comptes">
        <?php if ($accounts): ?>
            <div class="table-responsive"><table class="table orders-table management-table">
                <thead><tr><th scope="col">Nom</th><th scope="col">E-mail</th><th scope="col">Rôle</th><th scope="col">Actions</th></tr></thead>
                <tbody><?php foreach ($accounts as $account): ?><tr>
                    <td><?= ProductPresentation::echapperHtml($account['nom_user']) ?></td><td><?= ProductPresentation::echapperHtml($account['email']) ?></td><td><?= ProductPresentation::echapperHtml($account['role']) ?></td>
                    <td><div class="management-actions">
                        <a class="btn btn-outline-secondary btn-sm" href="/gestion/comptes/<?= (int)$account['id_user'] ?>/modifier">Modifier</a>
                        <?php if ((int)$account['id_user'] !== $actorId): ?><button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#deleteAction" data-delete-url="/gestion/comptes/<?= (int)$account['id_user'] ?>/supprimer" data-delete-name="<?= ProductPresentation::echapperHtml($account['nom_user']) ?>">Supprimer</button><?php endif; ?>
                    </div></td>
                </tr><?php endforeach; ?></tbody>
            </table></div>
            <div class="management-pagination"><span><?= (int)$total ?> compte(s)</span>
                <?php if ($pages > 1): ?><nav class="catalogue-pagination" aria-label="Pages des comptes">
                    <?php for ($number = 1; $number <= $pages; $number++): ?><a class="btn <?= $number === $page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="/gestion/comptes?<?= ProductPresentation::echapperHtml(http_build_query(['q' => $search, 'role' => $roleId, 'page' => $number])) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a><?php endfor; ?>
                </nav><?php endif; ?>
            </div>
        <?php else: ?><p class="catalogue-empty">Aucun compte trouvé. Ajoutez un compte ou changez les filtres.</p><?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../partials/delete-confirmation.php'; ?>
</body></html>
