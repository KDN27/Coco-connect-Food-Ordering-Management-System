<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if ($orders === []): ?>
    <p class="market-panel">You have not received any orders yet.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <?php $nextStatuses = $order->getAllowedTransitions($policy); ?>
        <section class="market-panel">
            <h2>Order #<?= $view->escape($order->getOrderNumber()) ?></h2>
            <p>Customer: <?= $view->escape((string) $order->getCustomerName()) ?> · <?= $view->escape((string) $order->getCreatedAt()) ?></p>
            <p>Status: <?= $view->escape($order->getStatus()) ?> · <?= $view->escape($order->getPaymentMethod()) ?> (<?= $view->escape($order->getPaymentStatus()) ?>)</p>
            <ul>
                <?php foreach ($order->getItems() as $item): ?>
                    <li><?= $item->getQuantity() ?> × <?= $view->escape($item->getProductName()) ?> — ₱<?= $view->escape($view->money($item->getLineTotal())) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total: ₱<?= $view->escape($view->money($order->getTotalAmount())) ?></strong></p>
            <?php if ($nextStatuses !== []): ?>
                <form class="market-inline-form" method="post" action="<?= $view->escape($view->url('seller/orders.php')) ?>">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="order_id" value="<?= (int) $order->getId() ?>">
                    <select name="status" required>
                        <?php foreach ($nextStatuses as $status): ?>
                            <option value="<?= $view->escape($status) ?>"><?= $view->escape($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="market-button" type="submit">Update status</button>
                </form>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
