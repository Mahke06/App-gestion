<div class="cart-content" data-cart-count-value="<?= (int)array_sum($_SESSION['cart'] ?? []) ?>">
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= ProductPresentation::echapperHtml($error) ?></div><?php endif; ?>
    <?php if ($missing): ?><div class="alert alert-warning" role="alert">Les jeux indisponibles ont été retirés du panier.</div><?php endif; ?>
    <?php if ($lines): ?>
        <div class="cart-layout">
            <div class="cart-lines">
                <?php foreach ($lines as $line): ?>
                    <?php $image = ProductPresentation::productImage($line['img']); ?>
                    <article class="cart-line" data-product-id="<?= (int)$line['id_product'] ?>">
                        <a class="cart-cover" href="/product/<?= (int)$line['id_product'] ?>" aria-label="<?= ProductPresentation::echapperHtml($line['nom_product']) ?>">
                            <?php if ($image): ?><img src="<?= ProductPresentation::echapperHtml($image) ?>" alt="" width="70" height="90"><?php endif; ?>
                        </a>
                        <div class="cart-line-info">
                            <a class="cart-product-name" href="/product/<?= (int)$line['id_product'] ?>"><?= ProductPresentation::echapperHtml($line['nom_product']) ?></a>
                            <span class="order-item-platform"><?= ProductPresentation::echapperHtml($line['nom_platforme']) ?></span>
                            <span class="order-item-price"><?= ProductPresentation::formaterPrix($line['prix']) ?> / unité</span>
                            <?php if ($line['quantity'] > (int)$line['stock']): ?><span class="text-danger" role="alert"><?php if ((int)$line['stock'] === 0): ?>Stock épuisé. Retirez le jeu du panier.<?php else: ?>Stock disponible : <?= (int)$line['stock'] ?>. Modifiez la quantité ou retirez le jeu.<?php endif; ?></span><?php endif; ?>
                            <div class="cart-actions">
                                <?php if ((int)$line['stock'] > 0): ?>
                                    <form class="cart-quantity" method="post" action="/cart/update" data-network-resilience-custom="1">
                                        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="product_id" value="<?= (int)$line['id_product'] ?>">
                                        <label for="quantity-<?= $cartContext ?>-<?= (int)$line['id_product'] ?>">Qté</label>
                                        <input class="form-control" type="number" id="quantity-<?= $cartContext ?>-<?= (int)$line['id_product'] ?>" name="quantity" min="1" max="<?= min(99, (int)$line['stock']) ?>" value="<?= $line['quantity'] ?>" data-saved-quantity="<?= $line['quantity'] ?>" required>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="/cart/remove" data-network-resilience-custom="1">
                                    <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="product_id" value="<?= (int)$line['id_product'] ?>">
                                    <button class="cart-remove" type="submit" aria-label="Retirer <?= ProductPresentation::echapperHtml($line['nom_product']) ?> du panier" title="Retirer du panier">
                                        <img src="/images/icons/delete.png" width="20" height="20" alt="">
                                    </button>
                                </form>
                            </div>
                        </div>
                        <strong class="cart-line-total"><?= ProductPresentation::formaterPrix($line['subtotal']) ?></strong>
                    </article>
                <?php endforeach; ?>
            </div>
            <aside class="cart-summary">
                <h2>Récapitulatif</h2>
                <p class="cart-total"><span>Total</span><strong><?= ProductPresentation::formaterPrix($total) ?></strong></p>
                <p class="cart-delivery-note">Livraison numérique immédiate après paiement.</p>
                <?php if (($_SESSION['user']['role'] ?? null) === 'Utilisateur'): ?>
                    <form class="cart-checkout" method="post" action="/orders" data-cart-validation>
                        <input type="hidden" name="csrf_token" value="<?= ProductPresentation::echapperHtml($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="checkout_token" value="<?= ProductPresentation::echapperHtml($checkoutToken) ?>">
                        <button class="btn btn-primary" type="submit" data-cart-confirm>Valider mon panier</button>
                    </form>
                <?php elseif (empty($_SESSION['user'])): ?>
                    <a class="btn btn-primary" href="/login">Se connecter pour payer</a>
                <?php endif; ?>
            </aside>
        </div>
    <?php else: ?>
        <div class="catalogue-empty"><p>Votre panier est vide.</p><a class="btn btn-primary" href="/games">Découvrir les jeux</a></div>
    <?php endif; ?>
</div>
