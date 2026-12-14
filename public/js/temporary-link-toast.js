(() => {
    const element = document.querySelector('[data-expiring-toast]');
    if (!element) return;
    const remaining = Number(element.dataset.expiresAt) * 1000 - Date.now();
    if (remaining <= 0) { element.remove(); return; }
    const toast = bootstrap.Toast.getOrCreateInstance(element, { autohide: false });
    const countdown = element.querySelector('[data-expiring-countdown]');
    let expired = false;
    const expire = () => {
        expired = true;
        toast.hide();
    };
    element.addEventListener('shown.bs.toast', () => { if (expired) toast.hide(); });
    const refresh = () => {
        const seconds = Math.max(0, Math.ceil((Number(element.dataset.expiresAt) * 1000 - Date.now()) / 1000));
        if (countdown) countdown.textContent = String(seconds);
        if (seconds === 0) expire();
    };
    const interval = setInterval(refresh, 1000);
    const timeout = setTimeout(expire, remaining);
    element.addEventListener('hidden.bs.toast', () => {
        clearInterval(interval);
        clearTimeout(timeout);
        element.remove();
    });
    refresh();
    toast.show();
    document.addEventListener('visibilitychange', refresh);
})();
