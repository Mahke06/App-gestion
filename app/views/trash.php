<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <header class="management-heading">
        <h1 class="catalogue-title">Corbeille</h1>
        <p class="text-muted mb-0">Les éléments restaurés redeviennent actifs. Les éléments liés à des données historiques ne peuvent pas être supprimés définitivement.</p>
    </header>
    <?php if ($notice): ?><div class="alert alert-success" role="status"><?= ProductPresentation::echapperHtml($notice) ?></div><?php endif; ?>
    <section class="management-panel" aria-label="Éléments supprimés">
        <?php if ($items): ?>
            <div class="table-responsive">
                <table class="table orders-table management-table">
                    <thead><tr><th scope="col">Type</th><th scope="col">Élément</th><th scope="col">Supprimé le</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php $deletedAt = (new DateTimeImmutable($item['deleted_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i'); ?>
                        <tr>
                            <td><?= ProductPresentation::echapperHtml($item['category']) ?></td>
                            <td>
                                <?= ProductPresentation::echapperHtml($item['label']) ?>
                                <?php if ($item['detail']): ?><small class="d-block text-muted"><?= ProductPresentation::echapperHtml($item['detail']) ?></small><?php endif; ?>
                            </td>
                            <td><?= ProductPresentation::echapperHtml($deletedAt) ?></td>
                            <td>
                                <div class="management-actions">
                                    <form method="post" action="/corbeille/<?= ProductPresentation::echapperHtml($item['type']) ?>/<?= (int)$item['id'] ?>/restaurer">
                                        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="confirm" value="1">
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Restaurer</button>
                                    </form>
                                    <?php if ($isAdmin): ?>
                                        <form method="post" action="/corbeille/<?= ProductPresentation::echapperHtml($item['type']) ?>/<?= (int)$item['id'] ?>/supprimer-definitivement">
                                            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="confirm" value="1">
                                            <button class="btn btn-outline-danger btn-sm" type="submit" onclick="return confirm('Supprimer définitivement cet élément ? Cette action est irréversible.')">Supprimer définitivement</button>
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
            <p class="catalogue-empty">La corbeille est vide.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
