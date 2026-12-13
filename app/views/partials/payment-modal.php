<div class="modal fade order-modal payment-modal" id="paymentModal" tabindex="-1" aria-labelledby="paymentTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body payment-body" aria-live="polite">
                <div class="spinner-border payment-spinner" aria-hidden="true"></div>
                <span class="payment-check" aria-hidden="true" hidden>✓</span>
                <h2 id="paymentTitle">Paiement en cours…</h2>
                <p id="paymentMessage">Validation de la commande</p>
                <a class="btn btn-primary" id="paymentOrders" href="/orders" hidden>Voir la commande</a>
                <a class="btn btn-primary" id="paymentLogin" href="/login" hidden>Se connecter</a>
                <button class="btn btn-primary" id="paymentRetry" type="button" hidden>Réessayer</button>
                <button class="btn btn-outline-secondary" id="paymentClose" type="button" data-bs-dismiss="modal" hidden>Fermer</button>
            </div>
        </div>
    </div>
</div>
