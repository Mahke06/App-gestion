<section class="management-panel management-add-panel" aria-labelledby="newCategoryTitle">
    <h2 id="newCategoryTitle">Nouvelle catégorie</h2>
    <form class="management-inline-form" method="post" action="/gestion/categories">
        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
        <div class="management-field">
            <label class="visually-hidden" for="newCategoryName">Nom de catégorie</label>
            <input class="form-control<?= isset($errors['nom_category']) ? ' is-invalid' : '' ?>" id="newCategoryName" name="nom_category" required minlength="2" maxlength="100" placeholder="Nom de catégorie" value="<?= ProductPresentation::echapperHtml($categoryName) ?>">
            <div class="invalid-feedback"><?= ProductPresentation::echapperHtml($errors['nom_category'] ?? '') ?></div>
        </div>
        <button class="btn btn-primary" type="submit">+ Ajouter</button>
    </form>
</section>