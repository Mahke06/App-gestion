<div class="modal fade order-modal" id="deleteAction" tabindex="-1" aria-labelledby="deleteActionTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="deleteActionForm" method="post">
        <div class="modal-header">
            <h2 class="modal-title" id="deleteActionTitle">Confirmer la suppression</h2>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
            <p id="deleteActionName"></p>
            <label class="form-label" for="deleteActionComment">Commentaire (facultatif)</label>
            <textarea class="form-control" id="deleteActionComment" name="commentaire" rows="3" maxlength="1000"></textarea>
            <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="confirm" value="1">
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
            <button class="btn btn-danger" type="submit">Supprimer</button>
        </div>
    </form></div>
</div>
<script src="/js/delete-confirmation.js" defer></script>
