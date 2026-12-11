(() => {
    const modal = document.getElementById('orderDetails');
    if (!modal) return;
    const body = document.getElementById('orderDetailsBody');
    const title = document.getElementById('orderDetailsTitle');
    const actions = document.getElementById('orderDetailsActions');
    let pending;
    modal.addEventListener('shown.bs.modal', () => { modal.dataset.ready = '1'; });

    const element = (tag, text, className) => {
        const node = document.createElement(tag);
        if (text !== undefined) node.textContent = text;
        if (className) node.className = className;
        return node;
    };

    document.querySelectorAll('.order-row').forEach(row => {
        row.addEventListener('click', event => {
            if (!event.target.closest('button, a') && !window.getSelection()?.toString()) {
                row.querySelector('.order-trigger').click();
            }
        });
    });

    modal.addEventListener('show.bs.modal', async event => {
        modal.dataset.ready = '';
        modal.classList.remove('order-confirming');
        const id = event.relatedTarget?.dataset.orderId;
        if (!id) return;
        actions.replaceChildren();
        pending?.abort();
        const request = new AbortController();
        pending = request;
        title.textContent = 'Détails de la commande';
        body.replaceChildren(element('p', 'Chargement…', 'order-message'));
        body.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(`/orders/${encodeURIComponent(id)}/details`, {
                signal: request.signal,
                headers: { Accept: 'application/json' },
                cache: 'no-store'
            });
            const order = await response.json();
            if (!response.ok) throw new Error(order.error || 'Les détails sont indisponibles.');
            if (pending !== request || request.signal.aborted) return;
            title.textContent = `Commande ${order.reference}`;
            body.replaceChildren(element('p', order.statut, 'order-status'));
            if (order.pending) {
                const actionForm = (action, label, className) => {
                    const form = element('form');
                    form.method = 'post';
                    form.action = `/orders/${Number(id)}/${action}`;
                    [['csrf_token', order.csrf_token], ['confirmation', '1']].forEach(([name, value]) => {
                        const field = element('input'); field.type = 'hidden'; field.name = name; field.value = value; form.append(field);
                    });
                    const button = element('button', label, `btn ${className}`); button.type = 'submit'; form.append(button);
                    if (action === 'pay') { form.dataset.checkout = ''; button.dataset.checkoutButton = ''; }
                    let confirmed = false;
                    form.addEventListener('submit', event => {
                        if (confirmed) {
                            if (action !== 'pay') button.disabled = true;
                            return;
                        }
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        const previousTitle = title.textContent;
                        const previousBody = [...body.childNodes];
                        const previousActions = [...actions.childNodes];
                        const restore = () => {
                            modal.classList.remove('order-confirming');
                            title.textContent = previousTitle;
                            body.replaceChildren(...previousBody);
                            actions.replaceChildren(...previousActions);
                        };
                        modal.classList.add('order-confirming');
                        title.textContent = action === 'pay' ? 'Confirmer le paiement' : 'Annuler la commande';
                        body.replaceChildren(element('p', action === 'pay'
                            ? `Payer ${order.reference} : ${order.total} ?`
                            : `Annuler ${order.reference} ?`, 'mb-0'));
                        const back = element('button', 'Retour', 'btn btn-outline-secondary');
                        back.type = 'button';
                        back.addEventListener('click', () => { restore(); button.focus(); });
                        const accept = element('button', 'Confirmer', `btn ${action === 'pay' ? 'btn-primary' : 'btn-danger'}`);
                        accept.type = 'button';
                        accept.addEventListener('click', () => {
                            accept.disabled = true;
                            restore();
                            confirmed = true;
                            form.requestSubmit(button);
                            confirmed = false;
                        });
                        actions.replaceChildren(back, accept);
                        back.focus();
                    });
                    actions.append(form);
                };
                actionForm('cancel', 'Annuler', 'btn-outline-danger');
                const edit = element('a', 'Modifier', 'btn btn-outline-secondary'); edit.href = `/orders/${Number(id)}/edit`; actions.append(edit);
                if (order.can_pay) actionForm('pay', 'Payer', 'btn-primary');
            } else {
                const close = element('button', 'Fermer', 'btn btn-outline-secondary'); close.type = 'button'; close.dataset.bsDismiss = 'modal'; actions.append(close);
            }
            if (order.customer) {
                const customer = element('div', undefined, 'order-detail-customer');
                customer.append(element('strong', order.customer.name), element('span', order.customer.email));
                body.append(customer);
            }
            if (order.lines.length) {
                const list = element('ul', undefined, 'order-items');
                order.lines.forEach(line => {
                    const item = element('li', undefined, 'order-item');
                    const info = element('div');
                    const link = element('a', line.name, 'order-item-name');
                    link.href = `/product/${Number(line.product_id)}`;
                    info.append(link, element('span', line.platform, 'order-item-platform'));
                    if (line.available === false) info.append(element('span', 'Indisponible à la vente', 'order-item-price'));
                    info.append(element('span', `${line.quantity} × ${line.unit_price}`, 'order-item-price'));
                    item.append(info, element('strong', line.total, 'order-item-total'));
                    list.append(item);
                });
                body.append(list);
            } else {
                body.append(element('p', 'Cette commande ne contient aucun article.', 'order-message'));
            }
            const total = element('div', undefined, 'order-detail-total');
            total.append(element('span', 'Total'), element('strong', order.total));
            body.append(total);
        } catch (error) {
            if (error.name !== 'AbortError' && pending === request) {
                body.replaceChildren(element('p', error.message || 'Impossible de charger les détails.', 'order-message order-error'));
            }
        } finally {
            if (pending === request) body.removeAttribute('aria-busy');
        }
    });

    modal.addEventListener('hide.bs.modal', () => {
        pending?.abort();
        pending = null;
        body.removeAttribute('aria-busy');
    });
})();

// Ouvrir la commande demandée, même si elle se trouve sur une autre page.
const confirmedOrder = new URLSearchParams(window.location.search).get('order');
if (confirmedOrder && /^\d+$/.test(confirmedOrder)) {
    const trigger = document.querySelector(`.order-trigger[data-order-id="${confirmedOrder}"]`);
    if (trigger) trigger.click();
    else {
        const source = document.createElement('button'); source.dataset.orderId = confirmedOrder;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('orderDetails')).show(source);
    }
}
