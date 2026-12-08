<?php $escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/bootstrap.min.js" defer></script>
</head>
<body class="auth-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="auth-container">
        <div class="auth-column">
            <div class="card auth-card">
                <div class="card-body">
                <header class="auth-heading">
                    <img class="auth-logo" src="/images/logo.png" width="100" height="100" alt="Game Store">
                    <h1><?= !empty($_SESSION['user']) ? 'Mon compte' : 'Connexion' ?></h1>
                </header>
                <?php if (!empty($_SESSION['user'])): ?>
                    <div class="alert alert-success" role="status">Bienvenue, <?= $escape($_SESSION['user']['nom_user']) ?> !</div>
                    <form method="post" action="/logout">
                        <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                        <button class="btn btn-outline-secondary w-100" type="submit">Se déconnecter</button>
                    </form>
                <?php else: ?>
                    <?php if ($registered): ?>
                        <div class="alert alert-success" role="status">Compte créé.</div>
                    <?php endif; ?>
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger" role="alert"><?= $escape($error) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/login">
                        <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" autocomplete="username" placeholder="vous@exemple.com" required class="form-control" value="<?= $escape($email) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Votre mot de passe" required class="form-control">
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Se connecter</button>
                    </form>
                    <p class="auth-footer">Pas encore de compte ? <a href="/register">S'inscrire</a></p>
                <?php endif; ?>
                </div>
            </div>
        </div>
</main>
</body>
</html>
