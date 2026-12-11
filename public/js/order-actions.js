(() => {
    const dialog = document.getElementById('orderActionConfirmation');
    if (!dialog) return;
    const modal = bootstrap.Modal.getOrCreateInstance(dialog);
    const accept = document.getElementById('orderActionConfirm');
    let pending;
    let source;
    let confirmed = false;

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-confirm-order]')) return;
        if (form.dataset.confirmed === '1') { delete form.dataset.confirmed; return; }
        event.preventDefault();
        event.stopImmediatePropagation();
        if (pending) return;
        pending = form;
        source = event.submitter;
        confirmed = false;
        const payment = form.dataset.confirmOrder === 'pay';
        document.getElementById('orderActionTitle').textContent = payment ? 'Confirmer le paiement' : 'Annuler la commande';
        document.getElementById('orderActionMessage').textContent = payment
            ? `Payer ${dialog.dataset.reference} : ${dialog.dataset.total} ?`
            : `Annuler ${dialog.dataset.reference} ?`;
        accept.className = `btn ${payment ? 'btn-primary' : 'btn-danger'}`;
        accept.disabled = true;
        modal.show();
    }, true);

    accept.addEventListener('click', () => {
        if (!pending || accept.disabled) return;
        confirmed = true;
        accept.disabled = true;
        modal.hide();
    });
    dialog.addEventListener('shown.bs.modal', () => {
        accept.disabled = false;
        dialog.querySelector('.modal-footer [data-bs-dismiss]').focus();
    });
    dialog.addEventListener('hidden.bs.modal', () => {
        const form = pending;
        pending = null;
        if (confirmed && form) {
            form.dataset.confirmed = '1';
            form.requestSubmit();
        } else source?.focus();
    });
})();
