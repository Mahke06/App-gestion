<?php $escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/bootstrap.min.js" defer></script>
    <script src="/js/register-confirmation.js" defer></script>
</head>
<body class="auth-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="auth-container">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
        <div class="auth-column">
            <div class="card auth-card">
                <div class="card-body">
                <header class="auth-heading">
                    <img class="auth-logo" src="/images/logo.png" width="100" height="100" alt="Game Store">
                    <h1>Inscription</h1>
                </header>
                <?php if (!empty($errors['_global'])): ?>
                    <div class="alert alert-danger" role="alert"><?= $escape($errors['_global']) ?></div>
                <?php endif; ?>
                <form method="post" action="/register">
                    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                    <div class="mb-3">
                        <label for="nom_user" class="form-label">Nom d'utilisateur</label>
                        <input id="nom_user" name="nom_user" autocomplete="username" placeholder="Votre pseudo" required minlength="2" maxlength="100"
                               class="form-control <?= isset($errors['nom_user']) ? 'is-invalid' : '' ?>" value="<?= $escape($values['nom_user'] ?? '') ?>">
                        <div class="invalid-feedback"><?= $escape($errors['nom_user'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" placeholder="vous@exemple.com" required maxlength="254"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= $escape($values['email'] ?? '') ?>">
                        <div class="invalid-feedback"><?= $escape($errors['email'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Choisissez un mot de passe" required minlength="8" maxlength="72"
                               class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                        <div class="invalid-feedback"><?= $escape($errors['password'] ?? '') ?></div>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
                </form>
                <p class="auth-footer">Déjà un compte ? <a href="/login">Se connecter</a></p>
                </div>
            </div>
        </div>
</main>
<?php if (!empty($confirmationLink)): ?>
    <div class="registration-notification">
        <div class="toast registration-toast" id="registrationLink" role="status" aria-live="polite" aria-atomic="true" aria-labelledby="registrationLinkTitle" data-expires-at="<?= (int)$confirmationLink['expires_at'] ?>">
            <div class="toast-header"><strong id="registrationLinkTitle">Inscription</strong><button class="btn-close" type="button" data-bs-dismiss="toast" aria-label="Fermer"></button></div>
            <div class="toast-body">
                <a href="<?= $escape($confirmationLink['url']) ?>">Confirmer mon inscription</a>
                <p class="small text-muted mt-2 mb-0" role="timer" aria-live="off">Fermeture dans <span data-registration-countdown><?= max(0, (int)$confirmationLink['expires_at'] - time()) ?></span> s</p>
            </div>
        </div>
    </div>
    <noscript><p><a href="<?= $escape($confirmationLink['url']) ?>">Ouvrir le lien de confirmation</a></p></noscript>
<?php endif; ?>
</body>
</html>
