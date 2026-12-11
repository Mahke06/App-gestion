(() => {
    const total = document.querySelector('[data-order-total]');
    if (!total) return;
    const refresh = () => {
        let amount = 0;
        document.querySelectorAll('[data-unit-price]').forEach(line => {
            amount += Number(line.dataset.unitPrice) * (Number(line.querySelector('input').value) || 0);
        });
        total.textContent = `${amount.toLocaleString('fr-FR')} Ar`;
    };
    document.addEventListener('input', refresh);
    refresh();
})();
