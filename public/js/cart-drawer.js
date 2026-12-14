(() => {
    const panel = document.getElementById('cartDrawer');
    if (!panel) return;
    const drawer = bootstrap.Offcanvas.getOrCreateInstance(panel);
    const body = document.getElementById('cartDrawerBody');
    const error = panel.querySelector('.cart-drawer-error');
    let pending;
    let quantityTimer;
    let quantityDraft;
    let quantitySaving = false;
    const count = value => {
        document.querySelectorAll('[data-cart-count]').forEach(node => { node.textContent = value; });
        document.querySelector('.cart-floating')?.setAttribute('aria-label', `Ouvrir le panier : ${value} article(s)`);
    };
    const lockCheckout = locked => {
        document.querySelectorAll('[data-cart-confirm]').forEach(link => {
            link.disabled = locked;
            link.classList.toggle('disabled', locked);
            link.setAttribute('aria-disabled', String(locked));
        });
    };
    document.addEventListener('click', event => {
        if (event.target.closest('[data-cart-confirm][aria-disabled="true"]')) event.preventDefault();
    });
    const lockQuantities = locked => document.querySelectorAll('.cart-quantity input[name=quantity]').forEach(input => { input.readOnly = locked; });

    function quantityChanged(event) {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || !input.matches('.cart-quantity input[name=quantity]') || input.readOnly) return;
        clearTimeout(quantityTimer);
        quantityDraft = input;
        input.classList.toggle('is-invalid', !input.validity.valid);
        lockCheckout(true);
        if (!input.validity.valid) {
            if (event.type === 'change') input.reportValidity();
            return;
        }
        const save = () => { quantityDraft = null; if (input.isConnected) input.form.requestSubmit(); };
        if (event.type === 'change') save();
        else quantityTimer = setTimeout(save, 300);
    }
    document.addEventListener('input', quantityChanged);
    document.addEventListener('change', quantityChanged);
    const failure = (message, retry) => {
        if (retry) NetworkResilience.retryPanel(error, message, retry);
        else { error.textContent = message; error.hidden = false; }
    };

    async function content(context, signal) {
        const response = await fetch(`/cart/panel?context=${context}`, { cache: 'no-store', signal });
        if (!response.ok) throw new Error('Le panier est indisponible. Réessayez.');
        return response.text();
    }
    async function refreshDrawer() {
        const activeProduct = body.contains(document.activeElement) ? document.activeElement.closest('.cart-line')?.dataset.productId : null;
        pending?.abort();
        const request = new AbortController();
        pending = request;
        error.hidden = true;
        body.setAttribute('aria-busy', 'true');
        try {
            const html = await content('drawer', request.signal);
            if (pending !== request || request.signal.aborted) return;
            // Fragment HTML de notre vue PHP : toutes les valeurs de produits y sont échappées.
            body.innerHTML = html;
            count(Number(body.querySelector('[data-cart-count-value]')?.dataset.cartCountValue || 0));
            if (activeProduct) {
                const input = body.querySelector(`.cart-line[data-product-id="${activeProduct}"] input[type=number]`);
                (input || panel.querySelector('[data-bs-dismiss=offcanvas]')).focus();
            }
        } catch (problem) {
            if (problem.name !== 'AbortError' && pending === request) failure(problem.message);
        } finally {
            if (pending === request) body.removeAttribute('aria-busy');
        }
    }
    panel.addEventListener('show.bs.offcanvas', refreshDrawer);
    if (location.hash === '#cartDrawer') {
        drawer.show();
        history.replaceState(history.state, '', location.pathname + location.search);
    }
    window.addEventListener('pageshow', event => {
        if (event.persisted && panel.classList.contains('show')) refreshDrawer();
    });
    panel.addEventListener('hidden.bs.offcanvas', () => {
        pending?.abort();
        pending = null;
        body.removeAttribute('aria-busy');
    });
    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.matches('[data-cart-validation]')) {
            const validate = form.querySelector('[data-cart-confirm]');
            if (quantitySaving || quantityDraft?.isConnected || validate.disabled) { event.preventDefault(); return; }
            validate.disabled = true;
            validate.textContent = 'Enregistrement…';
            return;
        }
        const action = new URL(form.action, location.href);
        if (action.origin !== location.origin || !['/cart/add', '/cart/update', '/cart/remove'].includes(action.pathname)) return;
        event.preventDefault();
        const button = event.submitter || form.querySelector('button');
        if (button?.disabled) return;
        const quantity = form.matches('.cart-quantity') ? form.querySelector('input[name=quantity]') : null;
        if (quantity && quantitySaving) return;
        if (quantity) {
            clearTimeout(quantityTimer);
            quantityDraft = null;
            quantitySaving = true;
            lockQuantities(true);
            lockCheckout(true);
        }
        const data = new FormData(form);
        if (button) button.disabled = true;
        error.hidden = true;
        try {
            const response = await NetworkResilience.request(form, data, { Accept: 'application/json' });
            const result = await response.json();
            if (!response.ok || result.success !== true) {
                const problem = new Error(result.error || 'Impossible de modifier le panier.');
                problem.retryable = response.status >= 500;
                throw problem;
            }
            count(result.count);
            if (panel.matches('.show, .showing')) await refreshDrawer();
            else drawer.show(button);
        } catch (problem) {
            const retryable = problem.retryable || problem instanceof TypeError || problem.name === 'AbortError';
            if (quantity && !retryable) quantity.value = quantity.dataset.savedQuantity;
            const retry = retryable ? () => {
                error.hidden = true;
                form.requestSubmit(button || undefined);
            } : null;
            if (!panel.matches('.show, .showing')) {
                panel.addEventListener('shown.bs.offcanvas', () => failure(problem.message || 'Connexion interrompue. Réessayez.', retry), { once: true });
                drawer.show(button);
            } else failure(problem.message || 'Connexion interrompue. Réessayez.', retry);
        } finally {
            if (quantity) {
                quantitySaving = false;
                lockQuantities(false);
                if (retryable) {
                    quantity.readOnly = true;
                    lockCheckout(true);
                } else lockCheckout(Boolean(quantityDraft?.isConnected));
            }
            if (button) button.disabled = false;
        }
    });
    document.addEventListener('cart:changed', event => {
        count(event.detail.count);
        if (panel.matches('.show, .showing')) refreshDrawer();
    });
})();
