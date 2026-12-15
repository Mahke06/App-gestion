<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?><script src="/js/trash.js" defer></script></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <header class="management-heading trash-heading">
        <div>
            <h1 class="catalogue-title">Corbeille</h1>
            <p>Les éléments liés à l’historique restent conservés.</p>
        </div>
        <?php if ($isAdmin && array_sum($counts) > 0): ?>
            <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#emptyTrashModal">Vider la corbeille</button>
        <?php endif; ?>
    </header>

    <?php if ($notice): ?><div class="alert alert-<?= $noticeType === 'warning' ? 'warning' : 'success' ?>" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>

    <nav class="nav nav-tabs trash-tabs" aria-label="Types d’éléments dans la corbeille">
        <?php foreach ($tabs as $key => $tab): ?>
            <a class="nav-link<?= $activeTab === $key ? ' active' : '' ?>" href="/corbeille?onglet=<?= ProductPresentation::echapperHtml($key) ?>"<?= $activeTab === $key ? ' aria-current="page"' : '' ?>>
                <?= ProductPresentation::echapperHtml($tab['label']) ?> <span class="badge text-bg-secondary ms-1"><?= (int)$counts[$key] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <section class="management-panel" aria-label="<?= ProductPresentation::echapperHtml($tabs[$activeTab]['label']) ?> supprimés">
        <?php if ($items): ?>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Élément</th><?php if ($activeTab === 'utilisateurs' || $activeTab === 'clients'): ?><th scope="col">Détail</th><?php endif; ?><th scope="col">Supprimé le</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php $deletedAt = (new DateTimeImmutable($item['deleted_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i'); ?>
                        <tr>
                            <td><?= ProductPresentation::echapperHtml($item['label']) ?></td>
                            <?php if ($activeTab === 'utilisateurs' || $activeTab === 'clients'): ?><td><?= ProductPresentation::echapperHtml($item['detail'] ?? '') ?></td><?php endif; ?>
                            <td><?= ProductPresentation::echapperHtml($deletedAt) ?></td>
                            <td>
                                <div class="management-actions">
                                    <form method="post" action="/corbeille/<?= ProductPresentation::echapperHtml($item['type']) ?>/<?= (int)$item['id'] ?>/restaurer">
                                        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="confirm" value="1">
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Restaurer</button>
                                    </form>
                                    <?php if ($isAdmin): ?>
                                        <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#trashDeleteModal"
                                            data-delete-url="/corbeille/<?= ProductPresentation::echapperHtml($item['type']) ?>/<?= (int)$item['id'] ?>/supprimer-definitivement"
                                            data-delete-name="<?= ProductPresentation::echapperHtml($item['label']) ?>">Supprimer définitivement</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="catalogue-empty">Aucun élément dans cet onglet.</p>
        <?php endif; ?>
    </section>
</main>

<?php if ($isAdmin): ?>
    <div class="modal fade order-modal" id="trashDeleteModal" tabindex="-1" aria-labelledby="trashDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="trashDeleteForm" method="post">
                <div class="modal-header">
                    <h2 class="modal-title" id="trashDeleteTitle">Supprimer définitivement ?</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Cette action est irréversible : <strong id="trashDeleteName"></strong></p>
                    <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="confirm" value="1">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-danger" type="submit">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade order-modal" id="emptyTrashModal" tabindex="-1" aria-labelledby="emptyTrashTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="post" action="/corbeille/vider">
                <div class="modal-header">
                    <h2 class="modal-title" id="emptyTrashTitle">Vider la corbeille ?</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Les éléments sans lien historique seront supprimés définitivement.</p>
                    <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="confirm" value="1">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-danger" type="submit">Vider la corbeille</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>
</body>
</html>
