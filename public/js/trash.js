(() => {
    const modal = document.getElementById('trashDeleteModal');
    const form = document.getElementById('trashDeleteForm');
    if (!modal || !form) return;

    modal.addEventListener('show.bs.modal', event => {
        const source = event.relatedTarget;
        const path = source?.dataset.deleteUrl;
        if (!path || !/^\/corbeille\/(?:jeu|categorie|plateforme|client|compte)\/\d+\/supprimer-definitivement$/.test(path)) {
            event.preventDefault();
            return;
        }
        form.action = path;
        form.querySelector('[type=submit]').disabled = false;
        document.getElementById('trashDeleteName').textContent = source.dataset.deleteName;
    });

    form.addEventListener('submit', () => {
        form.querySelector('[type=submit]').disabled = true;
    });
})();
