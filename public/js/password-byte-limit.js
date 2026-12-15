document.querySelectorAll('input[data-max-bytes]').forEach(input => {
    const limit = Number(input.dataset.maxBytes);
    const checkLength = () => {
        const length = new TextEncoder().encode(input.value).length;
        input.setCustomValidity(length > limit ? 'Mot de passe trop long. Réduisez sa longueur.' : '');
    };

    input.addEventListener('input', checkLength);
    checkLength();
});
