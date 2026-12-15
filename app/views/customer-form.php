<?php $editing = isset($customer['id_customer']); $title = $editing ? 'Modifier le client' : 'Ajouter un client'; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head><?php require __DIR__ . '/partials/catalogue-head.php'; ?></head>
<body class="auth-page catalogue-page">
<?php require __DIR__ . '/partials/navigation.php'; ?>
<main class="catalogue-container">
    <?php require __DIR__ . '/partials/fil-ariane.php'; ?>
    <a class="catalogue-back" href="/customers">‹ Retour aux clients</a>
    <section class="customer-form-panel"><h1 class="catalogue-title"><?= $title ?></h1>
        <form method="post" action="<?= $editing ? '/customers/' . (int)$customer['id_customer'] . '/edit' : '/customers/new' ?>">
            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
            <div><label class="form-label" for="customerName">Nom du client</label><input class="form-control <?= isset($errors['nom_customer']) ? 'is-invalid' : '' ?>" id="customerName" name="nom_customer" required pattern=".*\S.*" minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($customer['nom_customer']) ?>"><div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_customer'] ?? '') ?></div></div>
            <div><label class="form-label" for="customerAccount">Compte associé</label><select class="form-select <?= isset($errors['id_user']) ? 'is-invalid' : '' ?>" id="customerAccount" name="id_user" required<?= $customer['orders_count'] ? ' disabled' : '' ?>>
                <option value="">Choisir un compte</option><?php foreach ($users as $account): ?><option value="<?= (int)$account['id_user'] ?>"<?= (int)$customer['id_user']===(int)$account['id_user'] ? ' selected' : '' ?>><?= ProductPresentation::echapperHtml($account['nom_user'] . ' — ' . $account['email']) ?></option><?php endforeach; ?>
            </select><div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['id_user'] ?? '') ?></div>
            <?php if ($customer['orders_count']): ?><input type="hidden" name="id_user" value="<?= (int)$customer['id_user'] ?>"><p class="form-text">Compte conservé pour l’historique des commandes.</p><?php endif; ?></div>
            <div class="customer-actions"><button class="btn btn-primary" type="submit">Enregistrer</button><a class="btn btn-outline-secondary" href="/customers">Annuler</a></div>
        </form>
    </section>
</main>
</body></html>
