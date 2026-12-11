<?php $escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?></head>
<body class="auth-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="auth-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <div class="auth-column"><div class="card auth-card"><div class="card-body">
        <header class="auth-heading">
            <img class="auth-logo" src="/images/logo.png" width="100" height="100" alt="Game Store">
            <h1>Confirmer l’inscription</h1>
        </header>
        <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= $escape($error) ?></div><?php endif; ?>
        <?php if ($valid): ?>
            <p>Confirmez la création de votre compte.</p>
            <form method="post" action="/register/confirmation">
                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="token" value="<?= $escape($token) ?>">
                <button class="btn btn-primary w-100" type="submit">Créer mon compte</button>
            </form>
        <?php else: ?>
            <a class="btn btn-primary w-100" href="/register">Recommencer l’inscription</a>
        <?php endif; ?>
    </div></div></div>
</main>
</body></html>
