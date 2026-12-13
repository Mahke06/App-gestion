(() => {
    const active = new WeakSet();
    const controls = new WeakMap();
    let statusBanner;

    function makeKey() {
        if (typeof crypto.randomUUID === 'function') return crypto.randomUUID().replace(/-/g, '');
        const values = new Uint8Array(32);
        crypto.getRandomValues(values);
        return Array.from(values, value => value.toString(16).padStart(2, '0')).join('');
    }

    function prepareForm(form) {
        let input = form.querySelector('input[name="request_key"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'request_key';
            input.value = makeKey();
            form.append(input);
        }
        return input.value;
    }

    function formData(form, submitter) {
        prepareForm(form);
        if (submitter instanceof HTMLElement && !submitter.disabled) {
            return new FormData(form, submitter);
        }
        return new FormData(form);
    }

    async function request(form, data, headers = {}) {
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 30000);
        try {
            return await fetch(form.action || location.href, {
                method: 'POST',
                body: data,
                headers,
                signal: controller.signal,
            });
        } finally {
            window.clearTimeout(timeout);
        }
    }

    function retryPanel(target, message, retry) {
        target.replaceChildren();
        const text = document.createElement('span');
        text.className = 'network-resilience-message';
        text.textContent = message;
        target.append(text);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-sm btn-outline-light ms-2 network-resilience-retry';
        button.textContent = 'Réessayer l’envoi';
        button.disabled = !navigator.onLine;
        button.addEventListener('click', () => {
            button.disabled = true;
            retry();
        });
        target.append(button);
        target.hidden = false;
        return button;
    }

    function connectionMessage() {
        return navigator.onLine
            ? 'La réponse du serveur n’a pas été reçue. Votre saisie est conservée.'
            : 'Connexion interrompue. Votre saisie est conservée sur cette page.';
    }

    function updateNetworkStatus() {
        if (!statusBanner) return;
        document.querySelectorAll('.network-resilience-retry, #paymentRetry').forEach(button => {
            button.disabled = !navigator.onLine;
        });
        if (!navigator.onLine) {
            statusBanner.textContent = 'Vous êtes hors ligne. Les formulaires restent sur cette page.';
            statusBanner.hidden = false;
            return;
        }
        if (!statusBanner.hidden) {
            statusBanner.textContent = 'Connexion rétablie. Vous pouvez réessayer les envois interrompus.';
            window.setTimeout(() => {
                if (navigator.onLine) statusBanner.hidden = true;
            }, 4000);
        }
    }

    function setBusy(form, busy) {
        if (busy) {
            const previous = Array.from(form.elements).map(element => [element, element.disabled]);
            controls.set(form, previous);
            previous.forEach(([element]) => { element.disabled = true; });
        } else {
            (controls.get(form) || []).forEach(([element, disabled]) => { element.disabled = disabled; });
            controls.delete(form);
        }
    }

    async function send(form, data, panel, submitter) {
        if (active.has(form)) return;
        active.add(form);
        setBusy(form, true);
        panel.hidden = true;
        let retryPending = false;
        try {
            const response = await request(form, data, { Accept: 'text/html' });
            if (response.redirected) {
                location.assign(response.url);
                return;
            }
            if (response.status >= 500) {
                retryPending = true;
                retryPanel(panel, `Le serveur est temporairement indisponible (${response.status}). Votre saisie est conservée.`, () => {
                    send(form, data, panel, submitter);
                });
                return;
            }
            const html = await response.text();
            document.open();
            document.write(html);
            document.close();
        } catch (error) {
            retryPending = true;
            retryPanel(panel, connectionMessage(), () => { send(form, data, panel, submitter); });
        } finally {
            active.delete(form);
            if (!retryPending) setBusy(form, false);
        }
    }

    function showStatus() {
        statusBanner = document.createElement('div');
        statusBanner.className = 'alert alert-warning network-status-banner';
        statusBanner.setAttribute('role', 'status');
        statusBanner.setAttribute('aria-live', 'polite');
        statusBanner.hidden = true;
        document.body.prepend(statusBanner);
        updateNetworkStatus();
    }

    document.addEventListener('DOMContentLoaded', showStatus, { once: true });
    window.addEventListener('offline', updateNetworkStatus);
    window.addEventListener('online', updateNetworkStatus);

    document.addEventListener('submit', event => {
        const form = event.target;
        if (form instanceof HTMLFormElement) prepareForm(form);
    }, true);

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() !== 'post'
            || form.dataset.networkResilienceCustom === '1') return;
        const action = new URL(form.action || location.href, location.href);
        if (action.origin !== location.origin) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        if (active.has(form)) return;

        let panel = form.nextElementSibling;
        if (!(panel instanceof HTMLElement) || !panel.matches('.network-resilience-alert')) {
            panel = document.createElement('div');
            panel.className = 'alert alert-warning network-resilience-alert mt-2';
            panel.setAttribute('role', 'alert');
            form.after(panel);
        }
        const data = formData(form, event.submitter);
        send(form, data, panel, event.submitter);
    });

    window.NetworkResilience = { formData, prepareForm, request, retryPanel };
})();
