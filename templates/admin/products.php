<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if ($products === []): ?>
    <p class="market-panel">There are no pending listings from approved sellers.</p>
<?php else: ?>
    <?php foreach ($products as $product): ?>
        <section class="market-panel">
            <h2><?= $view->escape($product->getName()) ?></h2>
            <p><?= $view->escape((string) $product->getBusinessName()) ?> · <?= $view->escape((string) $product->getCategoryName()) ?></p>
            <p><?= nl2br($view->escape($product->getDescription())) ?></p>
            <p>₱<?= $view->escape($view->money($product->getPrice())) ?> · Stock <?= $product->getStock() ?></p>
            <div class="market-actions">
                <form method="post" action="<?= $view->escape($view->url('admin/products.php')) ?>">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product->getId() ?>">
                    <input type="hidden" name="action" value="approve">
                    <button class="market-button" type="submit">Approve</button>
                </form>
                <form class="market-inline-form" method="post" action="<?= $view->escape($view->url('admin/products.php')) ?>">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product->getId() ?>">
                    <input type="hidden" name="action" value="reject">
                    <label class="market-muted">Reason
                        <input name="rejection_reason" maxlength="500">
                    </label>
                    <button class="market-button secondary" type="submit">Reject</button>
                </form>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
