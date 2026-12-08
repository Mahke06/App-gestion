(() => {
    const modal = document.getElementById('orderDetails');
    if (!modal) return;
    const body = document.getElementById('orderDetailsBody');
    const title = document.getElementById('orderDetailsTitle');
    let pending;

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
        const id = event.relatedTarget?.dataset.orderId;
        if (!id) return;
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
            body.replaceChildren();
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

// Ouvrir directement la commande confirmée après le paiement simulé.
const confirmedOrder = new URLSearchParams(window.location.search).get('order');
if (confirmedOrder && /^\d+$/.test(confirmedOrder)) {
    document.querySelector(`.order-trigger[data-order-id="${confirmedOrder}"]`)?.click();
}
