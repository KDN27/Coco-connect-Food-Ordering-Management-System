<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-grid">
    <article class="market-card">
        <h2>Shop</h2>
        <p>Browse approved products from local sellers.</p>
        <a class="market-button" href="<?= $view->escape($view->url('shop.php')) ?>">Browse products</a>
    </article>
    <article class="market-card">
        <h2>Your orders</h2>
        <p>Review order status and purchased items.</p>
        <a class="market-button secondary" href="<?= $view->escape($view->url('customer/orders.php')) ?>">Order history</a>
    </article>
    <article class="market-card">
        <h2>Sell on CocoConnect</h2>
        <?php if ($user->getSellerStatus() === 'pending'): ?>
            <p>Your seller application is awaiting administrator review.</p>
        <?php elseif ($user->getSellerStatus() === 'rejected'): ?>
            <p>Your previous application was not approved. You may update and resubmit it.</p>
        <?php else: ?>
            <p>Apply to list products after your seller account is approved.</p>
        <?php endif; ?>
        <a class="market-button secondary" href="<?= $view->escape($view->url('seller/apply.php')) ?>">Seller application</a>
    </article>
</section>

<section class="market-panel">
    <h2>Recent orders</h2>
    <?php if ($orders === []): ?>
        <p class="market-muted">You have not placed an order yet.</p>
    <?php else: ?>
        <div class="market-table-wrap">
            <table class="market-table">
                <thead><tr><th>Order</th><th>Status</th><th>Total</th><th>Placed</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><a href="<?= $view->escape($view->url('customer/orders.php')) ?>">#<?= $view->escape($order->getOrderNumber()) ?></a></td>
                        <td><?= $view->escape($order->getStatus()) ?></td>
                        <td>₱<?= $view->escape($view->money($order->getTotalAmount())) ?></td>
                        <td><?= $view->escape((string) $order->getCreatedAt()) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
