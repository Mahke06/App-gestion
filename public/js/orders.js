// Toute la ligne ouvre la commande ; le lien reste utilisable au clavier ou dans un nouvel onglet.
document.addEventListener('click', event => {
    const row = event.target.closest('.order-row');
    if (!row || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    if (event.target.closest('a, button, input, select, textarea') || window.getSelection()?.toString()) return;
    row.querySelector('a.order-trigger')?.click();
});
