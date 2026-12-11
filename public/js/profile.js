(() => {
    const settings = document.getElementById('profileSettings');
    if (!settings) return;
    settings.addEventListener('shown.bs.modal', () => {
        (settings.querySelector('.is-invalid') || settings.querySelector('input:not([type=hidden])'))?.focus();
    });
    settings.addEventListener('hidden.bs.modal', () => {
        settings.querySelectorAll('input[type=password]').forEach(input => { input.value = ''; });
    });
    if (settings.dataset.openOnError === '1') bootstrap.Modal.getOrCreateInstance(settings).show();
    const logout = document.getElementById('logoutConfirmation');
    logout.addEventListener('shown.bs.modal', () => {
        logout.querySelector('.modal-footer [data-bs-dismiss]')?.focus();
    });
})();
