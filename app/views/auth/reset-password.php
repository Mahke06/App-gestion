<?php $escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau mot de passe</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/bootstrap.min.js" defer></script>
    <script src="/js/password-byte-limit.js" defer></script>
</head>
<body class="auth-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="auth-container">
    <?php require __DIR__ . '/../partials/fil-ariane.php'; ?>
    <div class="auth-column">
        <div class="card auth-card">
            <div class="card-body">
                <header class="auth-heading">
                    <img class="auth-logo" src="/images/logo.png" width="100" height="100" alt="Game Store">
                    <h1>Nouveau mot de passe</h1>
                </header>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= $escape($error) ?></div>
                <?php endif; ?>
                <?php if ($valid): ?>
                    <form method="post" action="/reset-password">
                        <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="token" value="<?= $escape($token) ?>">
                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" maxlength="72" data-max-bytes="72"
                                   class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= $escape($errors['password'] ?? '') ?></div>
                        </div>
                        <div class="mb-3">
                            <label for="confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input id="confirmation" name="password_confirm" type="password" autocomplete="new-password" required minlength="8" maxlength="72" data-max-bytes="72"
                                   class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= $escape($errors['password_confirm'] ?? '') ?></div>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Enregistrer le mot de passe</button>
                    </form>
                <?php endif; ?>
                <p class="auth-footer"><a href="/login">Retour à la connexion</a></p>
            </div>
        </div>
    </div>
</main>
</body>
</html>
