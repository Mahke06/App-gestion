<?php if (!empty($temporaryLinkToast['url']) && !empty($temporaryLinkToast['expires_at'])): ?>
    <div class="temporary-link-notification">
        <div class="toast temporary-link-toast" id="temporaryLinkToast" role="status" aria-live="polite" aria-atomic="true"
             aria-labelledby="temporaryLinkToastTitle" data-expiring-toast data-expires-at="<?= (int)$temporaryLinkToast['expires_at'] ?>">
            <div class="toast-header">
                <strong id="temporaryLinkToastTitle"><?= $escape($temporaryLinkToast['title'] ?? 'Lien temporaire') ?></strong>
                <button class="btn-close" type="button" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
            <div class="toast-body">
                <a href="<?= $escape($temporaryLinkToast['url']) ?>"><?= $escape($temporaryLinkToast['action'] ?? 'Ouvrir le lien') ?></a>
                <p class="small text-muted mt-2 mb-0" role="timer" aria-live="off">
                    Fermeture dans <span data-expiring-countdown><?= max(0, (int)$temporaryLinkToast['expires_at'] - time()) ?></span> s
                </p>
            </div>
        </div>
    </div>
    <noscript><p><a href="<?= $escape($temporaryLinkToast['url']) ?>"><?= $escape($temporaryLinkToast['action'] ?? 'Ouvrir le lien') ?></a></p></noscript>
<?php endif; ?>
