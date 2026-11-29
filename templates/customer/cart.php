<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if ($items === []): ?>
    <p class="market-panel">Your cart is empty. <a href="<?= $view->escape($view->url('shop.php')) ?>">Browse the shop</a>.</p>
<?php else: ?>
    <section class="market-panel">
        <div class="market-table-wrap">
            <table class="market-table">
                <thead><tr><th>Product</th><th>Seller</th><th>Price</th><th>Quantity</th><th>Line total</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <?php $available = $item->isAvailable(); ?>
                    <tr>
                        <td><?= $view->escape($item->getProductName()) ?>
                            <?php if (!$available): ?><p class="market-flash error">Unavailable or insufficient stock</p><?php endif; ?>
                        </td>
                        <td><?= $view->escape($item->getBusinessName()) ?></td>
                        <td>₱<?= $view->escape($view->money($item->getUnitPrice())) ?></td>
                        <td>
                            <form class="market-inline-form" method="post" action="<?= $view->escape($view->url('customer/cart.php')) ?>">
                                <?= $view->csrfField() ?>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="cart_item_id" value="<?= (int) $item->getId() ?>">
                                <input aria-label="Quantity" name="quantity" type="number" min="1" max="999" value="<?= $item->getQuantity() ?>">
                                <button class="market-button secondary" type="submit">Update</button>
                            </form>
                        </td>
                        <td>
                            <?php if ($available): ?>
                                ₱<?= $view->escape($view->money($item->getLineTotal())) ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" action="<?= $view->escape($view->url('customer/cart.php')) ?>">
                                <?= $view->csrfField() ?>
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="cart_item_id" value="<?= (int) $item->getId() ?>">
                                <button class="market-button secondary" type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p><strong>Available items subtotal: ₱<?= $view->escape($subtotal->toDecimal()) ?></strong></p>
        <?php if ($hasUnavailableItems): ?>
            <p class="market-flash error">Remove unavailable items or reduce quantities before checkout.</p>
        <?php else: ?>
            <a class="market-button" href="<?= $view->escape($view->url('customer/checkout.php')) ?>">Continue to checkout</a>
        <?php endif; ?>
    </section>
<?php endif; ?>
