(() => {
    const total = document.querySelector('[data-order-total]');
    if (!total) return;
    const price = amount => `${amount.toLocaleString('fr-FR')} Ar`;
    const refresh = () => {
        let amount = 0;
        let count = 0;
        document.querySelectorAll('[data-unit-price]').forEach(line => {
            const quantity = Math.max(0, Number(line.querySelector('input').value) || 0);
            const subtotal = Number(line.dataset.unitPrice) * quantity;
            amount += subtotal;
            count += quantity;
            line.querySelector('[data-order-subtotal]').textContent = price(subtotal);
        });
        total.textContent = price(amount);
        document.querySelector('[data-order-count]').textContent = count;
    };
    document.addEventListener('input', event => {
        if (event.target.matches('.order-edit-quantity')) refresh();
    });
    refresh();
})();
