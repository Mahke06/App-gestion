<?php $editing = isset($account['id_user']); $self = $editing && (int)$account['id_user'] === $actorId; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head><?php require __DIR__ . '/../partials/catalogue-head.php'; ?><script src="/js/password-byte-limit.js" defer></script></head>
<body class="auth-page catalogue-page management-page">
<?php require __DIR__ . '/../partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/../partials/fil-ariane.php'; ?>
    <a class="catalogue-back" href="/gestion/comptes">‹ Retour aux comptes</a>
    <section class="management-panel management-form-panel">
        <h1 class="catalogue-title"><?= ProductPresentation::echapperHtml($title) ?></h1>
        <form class="management-form" method="post" action="<?= $editing ? '/gestion/comptes/' . (int)$account['id_user'] . '/modifier' : '/gestion/comptes' ?>">
            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
            <div class="management-form-grid">
                <div class="management-field"><label class="form-label" for="accountName">Nom</label><input class="form-control<?= isset($errors['nom_user']) ? ' is-invalid' : '' ?>" id="accountName" name="nom_user" required pattern=".*\S.*" minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($account['nom_user']) ?>"><div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_user'] ?? '') ?></div></div>
                <div class="management-field"><label class="form-label" for="accountEmail">E-mail</label><input class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>" id="accountEmail" name="email" type="email" required maxlength="254" value="<?= ProductPresentation::echapperHtml($account['email']) ?>"><div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['email'] ?? '') ?></div></div>
                <div class="management-field"><label class="form-label" for="accountRole">Rôle</label><select class="form-select<?= isset($errors['id_role']) ? ' is-invalid' : '' ?>" id="accountRole" name="id_role" required<?= $self ? ' disabled' : '' ?>>
                    <option value="">Choisir un rôle</option><?php foreach ($roles as $role): ?><option value="<?= (int)$role['id_role'] ?>"<?= (int)$account['id_role'] === (int)$role['id_role'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($role['libelle']) ?></option><?php endforeach; ?>
                </select><div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['id_role'] ?? '') ?></div>
                    <?php if ($self): ?><input type="hidden" name="id_role" value="<?= (int)$account['id_role'] ?>"><p class="form-text">Votre rôle ne peut pas être modifié ici.</p><?php endif; ?>
                </div>
                <?php if (!$editing): ?><div class="management-field"><label class="form-label" for="accountPassword">Mot de passe</label><input class="form-control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" id="accountPassword" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" data-max-bytes="72"><div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['password'] ?? '') ?></div></div><?php endif; ?>
            </div>
            <div class="management-form-actions"><a class="btn btn-outline-secondary" href="/gestion/comptes">Annuler</a><button class="btn btn-primary" type="submit">Enregistrer</button></div>
        </form>
    </section>
</main>
</body></html>
