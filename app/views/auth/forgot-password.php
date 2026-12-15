<?php $escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/bootstrap.min.js" defer></script>
    <script src="/js/temporary-link-toast.js" defer></script>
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
                    <h1>Mot de passe oublié</h1>
                </header>
                <?php if ($sent): ?>
                    <div class="alert alert-info" role="status">Demande traitée.</div>
                <?php endif; ?>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= $escape($error) ?></div>
                <?php endif; ?>
                <form method="post" action="/forgot-password">
                    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse e-mail</label>
                        <input id="email" name="email" type="email" autocomplete="email" required maxlength="254"
                               class="form-control" value="<?= $escape($email) ?>">
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Envoyer le lien</button>
                </form>
                <p class="auth-footer"><a href="/login">Retour à la connexion</a></p>
            </div>
        </div>
    </div>
</main>
<?php if (!empty($resetLink)): ?>
    <?php
    $temporaryLinkToast = [
        'title' => 'Mot de passe oublié : ceci est un appercu de l email qui devrait etre envoye a l utilisateur pour reinitialiser son mot de passe',
        'url' => $resetLink['url'],
        'action' => 'Créer un nouveau mot de passe',
        'expires_at' => (int)$resetLink['expires_at'],
    ];
    require __DIR__ . '/partials/temporary-link-toast.php';
    ?>
<?php endif; ?>
</body>
</html>
