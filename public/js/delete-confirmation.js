(() => {
    const modal = document.getElementById('deleteAction');
    if (!modal) return;
    const form = document.getElementById('deleteActionForm');
    modal.addEventListener('show.bs.modal', event => {
        const source = event.relatedTarget;
        const path = source?.dataset.deleteUrl;
        if (!path || !/^\/(?:customers\/\d+\/delete|gestion\/(?:jeux|categories|platformes|comptes)\/\d+\/supprimer)$/.test(path)) {
            event.preventDefault(); return;
        }
        form.reset();
        form.action = path;
        form.querySelector('[type=submit]').disabled = false;
        document.getElementById('deleteActionName').textContent = source.dataset.deleteName;
    });
    form.addEventListener('submit', () => { form.querySelector('[type=submit]').disabled = true; });
})();
