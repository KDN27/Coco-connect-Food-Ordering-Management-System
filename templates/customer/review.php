<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-panel">
    <h2><?= $view->escape($productName) ?></h2>
    <?php if ($alreadyReviewed): ?>
        <p>You have already reviewed this product.</p>
    <?php else: ?>
        <form class="market-form" method="post" action="<?= $view->escape($view->url('customer/review.php')) ?>">
            <?= $view->csrfField() ?>
            <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
            <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
            <label>Rating
                <select name="rating" required>
                    <option value="">Choose a rating</option>
                    <option value="5">5 — Excellent</option>
                    <option value="4">4 — Good</option>
                    <option value="3">3 — Okay</option>
                    <option value="2">2 — Poor</option>
                    <option value="1">1 — Very poor</option>
                </select>
            </label>
            <label>Review <textarea name="body" minlength="3" maxlength="60000" required></textarea></label>
            <button class="market-button" type="submit">Submit review</button>
        </form>
    <?php endif; ?>
</section>
