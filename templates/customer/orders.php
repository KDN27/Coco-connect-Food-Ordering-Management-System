<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if ($orders === []): ?>
    <p class="market-panel">You have not placed any orders yet. <a href="<?= $view->escape($view->url('shop.php')) ?>">Browse the shop</a>.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <section class="market-panel">
            <h2>Order #<?= $view->escape($order->getOrderNumber()) ?></h2>
            <p><?= $view->escape((string) $order->getBusinessName()) ?> · <?= $view->escape((string) $order->getCreatedAt()) ?></p>
            <p>Status: <strong><?= $view->escape($order->getStatus()) ?></strong></p>
            <p>Payment: <?= $view->escape($order->getPaymentMethod()) ?> (<?= $view->escape($order->getPaymentStatus()) ?>)</p>
            <ul>
                <?php foreach ($order->getItems() as $item): ?>
                    <li>
                        <?= $item->getQuantity() ?> × <?= $view->escape($item->getProductName()) ?>
                        — ₱<?= $view->escape($view->money($item->getLineTotal())) ?>
                        <?php if ($order->getStatus() === 'Delivered' && !$item->hasBeenReviewed() && $user->canWriteReview()): ?>
                            · <a href="<?= $view->escape($view->url(
                                'customer/review.php?' . http_build_query([
                                    'order_id' => (int) $order->getId(),
                                    'product_id' => $item->getProductId(),
                                ])
                            )) ?>">Write a review</a>
                        <?php elseif ($item->hasBeenReviewed()): ?>
                            · Reviewed
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total: ₱<?= $view->escape($view->money($order->getTotalAmount())) ?></strong></p>
            <?php if ($order->canTransitionUsing($policy, 'Cancelled')): ?>
                <form method="post" action="<?= $view->escape($view->url('customer/orders.php')) ?>">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="action" value="cancel">
                    <input type="hidden" name="order_id" value="<?= (int) $order->getId() ?>">
                    <button class="market-button secondary" type="submit">Cancel pending order</button>
                </form>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
