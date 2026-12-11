<div class="modal fade order-modal profile-settings-modal" id="profileSettings" tabindex="-1" aria-labelledby="profileSettingsTitle" aria-hidden="true" data-open-on-error="<?= !empty($profileErrors) || !empty($passwordErrors) ? '1' : '0' ?>">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="profileSettingsTitle">Modifier les paramètres</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <h3>Informations personnelles</h3>
            <form class="profile-edit-form" method="post" action="/profil/modifier">
                <?php if (!empty($profileErrors['_global'])): ?><div class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($profileErrors['_global']) ?></div><?php endif; ?>
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div>
                    <label class="form-label" for="profileName">Nom d’utilisateur</label>
                    <input class="form-control<?= isset($profileErrors['nom_user']) ? ' is-invalid' : '' ?>" id="profileName" name="nom_user" required minlength="2" maxlength="100" value="<?= ProductPresentation::echapperHtml($profileValues['nom_user']) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($profileErrors['nom_user'] ?? '') ?></div>
                </div>
                <div>
                    <label class="form-label" for="profileEmail">E-mail</label>
                    <input class="form-control<?= isset($profileErrors['email']) ? ' is-invalid' : '' ?>" id="profileEmail" name="email" type="email" required maxlength="254" value="<?= ProductPresentation::echapperHtml($profileValues['email']) ?>">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($profileErrors['email'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer mes informations</button>
            </form>
                <hr class="profile-settings-divider">
                <h3>Changer le mot de passe</h3>
            <form class="profile-edit-form" method="post" action="/profil/mot-de-passe">
                <?php if (!empty($passwordErrors['_global'])): ?><div class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($passwordErrors['_global']) ?></div><?php endif; ?>
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <div>
                    <label class="form-label" for="oldPassword">Mot de passe actuel</label>
                    <input class="form-control<?= isset($passwordErrors['ancien_mot_de_passe']) ? ' is-invalid' : '' ?>" id="oldPassword" name="ancien_mot_de_passe" type="password" autocomplete="current-password" required>
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($passwordErrors['ancien_mot_de_passe'] ?? '') ?></div>
                </div>
                <div>
                    <label class="form-label" for="newPassword">Nouveau mot de passe</label>
                    <input class="form-control<?= isset($passwordErrors['nouveau_mot_de_passe']) ? ' is-invalid' : '' ?>" id="newPassword" name="nouveau_mot_de_passe" type="password" autocomplete="new-password" required minlength="8" maxlength="72">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($passwordErrors['nouveau_mot_de_passe'] ?? '') ?></div>
                </div>
                <div>
                    <label class="form-label" for="confirmPassword">Confirmer le nouveau mot de passe</label>
                    <input class="form-control<?= isset($passwordErrors['confirmation_mot_de_passe']) ? ' is-invalid' : '' ?>" id="confirmPassword" name="confirmation_mot_de_passe" type="password" autocomplete="new-password" required minlength="8" maxlength="72">
                    <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($passwordErrors['confirmation_mot_de_passe'] ?? '') ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Modifier le mot de passe</button>
            </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade order-modal" id="logoutConfirmation" tabindex="-1" aria-labelledby="logoutConfirmationTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="/logout">
            <div class="modal-header">
                <h2 class="modal-title" id="logoutConfirmationTitle">Se déconnecter</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body"><p class="mb-0">Confirmer la déconnexion ?</p></div>
            <div class="modal-footer">
                <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="confirm" value="1">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-danger" type="submit">Se déconnecter</button>
            </div>
        </form>
    </div>
</div>
