(() => {
    const modalElement = document.getElementById('paymentModal');
    if (!modalElement) return;
    const modal = new bootstrap.Modal(modalElement, { backdrop: 'static', keyboard: false });
    const title = document.getElementById('paymentTitle');
    const message = document.getElementById('paymentMessage');
    const spinner = modalElement.querySelector('.payment-spinner');
    const check = modalElement.querySelector('.payment-check');
    const orders = document.getElementById('paymentOrders');
    const login = document.getElementById('paymentLogin');
    const close = document.getElementById('paymentClose');
    let busy = false;
    let paid = false;
    let returnToDrawer = false;
    modalElement.addEventListener('hide.bs.modal', event => { if (busy) event.preventDefault(); });
    modalElement.addEventListener('hidden.bs.modal', () => {
        if (returnToDrawer && !paid) bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('cartDrawer')).show();
    });
    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-checkout]')) return;
        event.preventDefault();
        if (busy || paid) return;
        const pay = form.querySelector('[data-checkout-button]');
        const data = new FormData(form);
        busy = true;
        pay.disabled = true;
        spinner.hidden = false;
        check.hidden = orders.hidden = login.hidden = close.hidden = true;
        title.textContent = 'Paiement en cours…';
        message.textContent = 'Validation de la commande';
        const drawerElement = document.getElementById('cartDrawer');
        returnToDrawer = drawerElement.contains(form) && drawerElement.matches('.show, .showing');
        if (returnToDrawer) {
            if (drawerElement.classList.contains('showing')) {
                await new Promise(resolve => drawerElement.addEventListener('shown.bs.offcanvas', resolve, { once: true }));
            }
            await new Promise(resolve => {
                drawerElement.addEventListener('hidden.bs.offcanvas', resolve, { once: true });
                bootstrap.Offcanvas.getInstance(drawerElement).hide();
            });
        }
        const detailModal = document.getElementById('orderDetails');
        if (detailModal?.classList.contains('show')) {
            if (detailModal.dataset.ready !== '1') {
                await new Promise(resolve => detailModal.addEventListener('shown.bs.modal', resolve, { once: true }));
            }
            await new Promise(resolve => {
                detailModal.addEventListener('hidden.bs.modal', resolve, { once: true });
                bootstrap.Modal.getInstance(detailModal).hide();
            });
        }
        modal.show();
        try {
            const [response] = await Promise.all([
                fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } }),
                new Promise(resolve => setTimeout(resolve, 1200))
            ]);
            const result = await response.json();
            if (!response.ok || result.success !== true || result.payment !== true) {
                if (response.status === 401) login.hidden = false;
                throw new Error(result.error || 'Le paiement a échoué. Réessayez.');
            }
            paid = true;
            check.hidden = false;
            title.textContent = 'Paiement validé';
            message.textContent = `${result.reference} · ${result.total}`;
            orders.href = `/orders?order=${Number(result.order_id)}`;
            orders.hidden = false;
            pay.textContent = 'Commande enregistrée';

        } catch (problem) {
            title.textContent = 'Paiement non confirmé';
            message.textContent = problem instanceof TypeError ? 'Connexion interrompue. Réessayez pour vérifier la commande.' : problem.message;
            close.hidden = false;
            pay.disabled = false;
        } finally {
            busy = false;
            spinner.hidden = true;
        }
    });
})();
