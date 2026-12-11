(() => {
    const delay = 500;
    const focusKey = 'filter-search-focus';
    const composing = new WeakSet();
    let timer;

    const searchForm = field => field instanceof HTMLInputElement && field.type === 'search'
        ? field.closest('form[data-auto-filters]') : null;

    const schedule = field => {
        const form = searchForm(field);
        if (!form) return;
        clearTimeout(timer);
        if (composing.has(field) || field.value.trim() === field.defaultValue.trim()) return;
        timer = setTimeout(() => { form.requestSubmit(); }, delay);
    };

    document.addEventListener('input', event => { schedule(event.target); });
    document.addEventListener('compositionstart', event => {
        if (!searchForm(event.target)) return;
        composing.add(event.target);
        clearTimeout(timer);
    });
    document.addEventListener('compositionend', event => {
        composing.delete(event.target);
        schedule(event.target);
    });

    // Les listes et les dates restent appliquées dès leur sélection.
    document.addEventListener('change', event => {
        const field = event.target;
        if (!(field instanceof HTMLSelectElement || field instanceof HTMLInputElement)) return;
        const form = field.closest('form[data-auto-filters]');
        if (!form || !(field instanceof HTMLSelectElement || field.type === 'date')) return;
        clearTimeout(timer);
        form.requestSubmit();
    });

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-auto-filters]')) return;
        clearTimeout(timer);
        const field = document.activeElement;
        if (searchForm(field) !== form) return;
        // Retrouver le champ et le curseur après le rechargement PHP.
        try {
            sessionStorage.setItem(focusKey, JSON.stringify({
                path: new URL(form.action).pathname,
                value: field.value.trim(),
                start: field.selectionStart,
                end: field.selectionEnd,
                scrollX: window.scrollX,
                scrollY: window.scrollY
            }));
        } catch { /* La recherche reste utilisable sans stockage local. */ }
    });

    window.addEventListener('pageshow', () => {
        try {
            const state = JSON.parse(sessionStorage.getItem(focusKey) || 'null');
            sessionStorage.removeItem(focusKey);
            const field = document.querySelector('form[data-auto-filters] input[type=search]');
            if (!state || state.path !== location.pathname || !field || field.value !== state.value) return;
            field.focus({ preventScroll: true });
            field.setSelectionRange(state.start, state.end);
            window.scrollTo(state.scrollX, state.scrollY);
        } catch { /* Aucun état à restaurer. */ }
    });
})();
