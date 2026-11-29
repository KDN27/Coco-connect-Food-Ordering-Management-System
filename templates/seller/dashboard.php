<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-grid">
    <article class="market-card">
        <h2>Products</h2>
        <?php if ($products === []): ?>
            <p>No product listings yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($products as $product): ?>
                    <li><?= $view->escape(ucfirst((string) $product['status'])) ?>: <?= (int) $product['total'] ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <a class="market-button" href="<?= $view->escape($view->url('seller/products.php')) ?>">Manage products</a>
    </article>
    <article class="market-card">
        <h2>Orders</h2>
        <p><?= $ordersTotal ?> order<?= $ordersTotal === 1 ? '' : 's' ?> received.</p>
        <a class="market-button secondary" href="<?= $view->escape($view->url('seller/orders.php')) ?>">Manage orders</a>
    </article>
</section>
