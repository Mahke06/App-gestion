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
    const retry = document.getElementById('paymentRetry');
    const close = document.getElementById('paymentClose');
    let busy = false;
    let paid = false;
    let returnToDrawer = false;
    let pendingForm;
    let pendingSubmitter;
    let pendingData;

    modalElement.addEventListener('hide.bs.modal', event => { if (busy) event.preventDefault(); });
    modalElement.addEventListener('hidden.bs.modal', () => {
        if (returnToDrawer && !paid) bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('cartDrawer')).show();
    });

    async function sendPayment(form, pay, data) {
        if (busy || paid) return;
        busy = true;
        pay.disabled = true;
        spinner.hidden = false;
        check.hidden = orders.hidden = login.hidden = retry.hidden = close.hidden = true;
        title.textContent = 'Paiement en cours…';
        message.textContent = 'Validation de la commande';

        const drawerElement = document.getElementById('cartDrawer');
        returnToDrawer = drawerElement && drawerElement.contains(form) && drawerElement.matches('.show, .showing');
        if (returnToDrawer && !modalElement.classList.contains('show')) {
            if (drawerElement.classList.contains('showing')) {
                await new Promise(resolve => drawerElement.addEventListener('shown.bs.offcanvas', resolve, { once: true }));
            }
            await new Promise(resolve => {
                drawerElement.addEventListener('hidden.bs.offcanvas', resolve, { once: true });
                bootstrap.Offcanvas.getInstance(drawerElement).hide();
            });
        }
        modal.show();

        try {
            const [response] = await Promise.all([
                NetworkResilience.request(form, data, { Accept: 'application/json' }),
                new Promise(resolve => setTimeout(resolve, 1200))
            ]);
            const result = await response.json();
            if (!response.ok || result.success !== true || result.payment !== true) {
                if (response.status === 401) login.hidden = false;
                const problem = new Error(result.error || 'Le paiement a échoué. Réessayez.');
                problem.retryable = response.status >= 500;
                throw problem;
            }
            paid = true;
            check.hidden = false;
            title.textContent = 'Paiement validé';
            message.textContent = `${result.reference} · ${result.total}`;
            orders.href = `/orders/${Number(result.order_id)}`;
            orders.hidden = false;
            pay.textContent = 'Commande enregistrée';
        } catch (problem) {
            title.textContent = 'Paiement non confirmé';
            const retryable = problem.retryable || problem instanceof TypeError || problem.name === 'AbortError';
            message.textContent = retryable
                ? (navigator.onLine
                    ? 'La réponse n’a pas été reçue. Réessayez avec le même envoi pour éviter une commande en double.'
                    : 'Connexion interrompue. Votre paiement peut être réessayé sans créer une commande en double.')
                : (problem.message || 'Le paiement a échoué.');
            close.hidden = false;
            retry.hidden = !retryable;
            pay.disabled = false;
        } finally {
            busy = false;
            spinner.hidden = true;
        }
    }

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-checkout]')) return;
        event.preventDefault();
        if (busy || paid) return;
        pendingForm = form;
        pendingSubmitter = event.submitter || form.querySelector('[data-checkout-button]');
        pendingData = NetworkResilience.formData(form, event.submitter);
        sendPayment(form, pendingSubmitter, pendingData);
    });

    retry.addEventListener('click', () => {
        if (!pendingForm || !pendingSubmitter || !pendingData) return;
        sendPayment(pendingForm, pendingSubmitter, pendingData);
    });
})();
