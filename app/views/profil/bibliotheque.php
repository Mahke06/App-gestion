<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <a class="catalogue-back" href="/profil">‹ Mon profil</a>
    <div class="catalogue-section-heading"><h1 class="catalogue-title">Ma bibliothèque</h1><span class="catalogue-count"><?= (int)$total ?> jeu<?= $total === 1 ? '' : 'x' ?></span></div>
    <?php if ($products): ?>
        <section class="games-grid" aria-label="Mes jeux achetés">
            <?php $libraryMode = true; $compact = false; ?>
            <?php foreach ($products as $game): ?>
                <?php require __DIR__ . '/../partials/product-card.php'; ?>
            <?php endforeach; ?>
        </section>
        <?php if ($pages > 1): ?><nav class="catalogue-pagination" aria-label="Pages de la bibliothèque">
            <?php for ($number=1; $number<=$pages; $number++): ?><a class="btn <?= $number===$page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="/bibliotheque?page=<?= $number ?>"<?= $number===$page ? ' aria-current="page"' : '' ?>><?= $number ?></a><?php endfor; ?>
        </nav><?php endif; ?>
    <?php else: ?><div class="catalogue-empty"><p>Aucun jeu acheté pour le moment.</p><a class="btn btn-primary" href="/games">Découvrir les jeux</a></div><?php endif; ?>
</main>
</body></html>
