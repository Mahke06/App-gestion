<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <div class="catalogue-section-heading"><h1 class="catalogue-title">Journal des actions</h1><span class="catalogue-count"><?= (int)$total ?> action(s)</span></div>
    <form class="catalogue-filters orders-filters" method="get" action="/admin/journal" data-auto-filters aria-label="Filtrer le journal">
        <div><label class="form-label" for="journalStart">Du</label><input class="form-control" id="journalStart" name="start" type="date" value="<?= ProductPresentation::echapperHtml($filters['start']) ?>"></div>
        <div><label class="form-label" for="journalEnd">Au</label><input class="form-control" id="journalEnd" name="end" type="date" value="<?= ProductPresentation::echapperHtml($filters['end']) ?>"></div>
        <div><label class="form-label" for="journalAction">Action</label><select class="form-select" id="journalAction" name="action"><option value="">Toutes les actions</option>
            <?php foreach ($actions as $key => $label): ?><option value="<?= $key ?>"<?= $filters['action'] === $key ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($label) ?></option><?php endforeach; ?>
        </select></div>
        <div><label class="form-label" for="journalAuthor">Auteur</label><select class="form-select" id="journalAuthor" name="author"><option value="">Tous les auteurs</option>
            <?php foreach ($authors as $author): ?><option value="<?= (int)$author['id_user'] ?>"<?= (int)$filters['author'] === (int)$author['id_user'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($author['nom_user']) ?> (#<?= (int)$author['id_user'] ?>)<?= $author['deleted_at'] ? ' · Supprimé' : '' ?></option><?php endforeach; ?>
        </select></div>
        <?php if ($filters['start'] || $filters['end'] || $filters['action'] || $filters['author']): ?><a class="filter-reset" href="/admin/journal">Effacer</a><?php endif; ?>
    </form>
    <?php if ($filterError): ?><div class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($filterError) ?></div><?php endif; ?>
    <section class="management-panel" aria-label="Historique des actions">
        <?php if ($activities): ?>
            <div class="table-responsive"><table class="table orders-table management-table audit-table">
                <thead><tr><th scope="col">Date</th><th scope="col">Action</th><th scope="col">Auteur</th><th scope="col">Détail</th></tr></thead>
                <tbody><?php foreach ($activities as $activity): ?><tr>
                    <td><?= (new DateTimeImmutable($activity['date_creation'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i') ?></td>
                    <td><?= ProductPresentation::echapperHtml($activity['activite']) ?></td>
                    <td><?= ProductPresentation::echapperHtml($activity['nom_user']) ?><?= $activity['author_deleted_at'] ? ' · Supprimé' : '' ?></td>
                    <td><?= nl2br(ProductPresentation::echapperHtml($activity['commentaire'] ?? '—')) ?></td>
                </tr><?php endforeach; ?></tbody>
            </table></div>
        <?php else: ?><p class="catalogue-empty"><?= $filterError ? 'Corrigez les filtres pour afficher le journal.' : 'Aucune action trouvée. Changez les filtres ou revenez après une action de gestion.' ?></p><?php endif; ?>
        <?php if ($pages > 1): ?>
            <?php $queryFilters = array_filter($filters, static fn($value) => $value !== '' && $value !== null); ?>
            <nav class="catalogue-pagination" aria-label="Pages du journal">
                <?php if ($page > 1): ?><a class="btn btn-outline-secondary" href="/admin/journal?<?= ProductPresentation::echapperHtml(http_build_query(array_merge($queryFilters, ['page' => $page - 1]))) ?>">Précédent</a><?php endif; ?>
                <?php for ($number = max(1, $page - 2); $number <= min($pages, $page + 2); $number++): ?><a class="btn <?= $number === $page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="/admin/journal?<?= ProductPresentation::echapperHtml(http_build_query(array_merge($queryFilters, ['page' => $number]))) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a><?php endfor; ?>
                <?php if ($page < $pages): ?><a class="btn btn-outline-secondary" href="/admin/journal?<?= ProductPresentation::echapperHtml(http_build_query(array_merge($queryFilters, ['page' => $page + 1]))) ?>">Suivant</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </section>
</main>
</body></html>
