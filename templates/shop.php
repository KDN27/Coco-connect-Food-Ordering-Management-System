<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if ($products === []): ?>
    <p class="market-panel">There are no approved products available yet.</p>
<?php else: ?>
    <section class="market-grid">
        <?php foreach ($products as $product): ?>
            <article class="market-card">
                <?php if ($product->getImagePath() !== null && $product->getImagePath() !== ''): ?>
                    <img class="market-product-image" src="<?= $view->escape($product->getImagePath()) ?>"
                         alt="<?= $view->escape($product->getName()) ?>" loading="lazy">
                <?php endif; ?>
                <p class="market-muted"><?= $view->escape((string) $product->getCategoryName()) ?> · <?= $view->escape((string) $product->getBusinessName()) ?></p>
                <h2><?= $view->escape($product->getName()) ?></h2>
                <p><?= nl2br($view->escape($product->getDescription())) ?></p>
                <p><strong>₱<?= $view->escape($view->money($product->getPrice())) ?></strong></p>
                <p class="market-muted">
                    <?= $product->getStock() ?> in stock ·
                    <?= $product->getReviewCount() ?> review<?= $product->getReviewCount() === 1 ? '' : 's' ?>
                    <?php if ($product->getAverageRating() !== null): ?>
                        · <?= $view->escape(number_format($product->getAverageRating(), 1)) ?>/5
                    <?php endif; ?>
                </p>
                <?php if ($user !== null && $user->canPlaceOrders()): ?>
                    <form class="market-form" method="post" action="<?= $view->escape($view->url('shop.php')) ?>">
                        <?= $view->csrfField() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product->getId() ?>">
                        <label>Quantity
                            <input name="quantity" type="number" min="1" max="999" value="1" required>
                        </label>
                        <button class="market-button" type="submit" <?= !$product->isInStock() ? 'disabled' : '' ?>>Add to cart</button>
                    </form>
                <?php elseif ($user === null): ?>
                    <p><a href="<?= $view->escape($view->url('index.php#auth')) ?>">Sign in to add to cart</a></p>
                <?php endif; ?>
                <?php foreach ($reviewsByProduct[$product->getId()] ?? [] as $review): ?>
                    <blockquote class="market-review">
                        <strong><?= $review->getRating() ?>/5 · <?= $view->escape((string) $review->getCustomerName()) ?></strong>
                        <p><?= nl2br($view->escape($review->getBody())) ?></p>
                    </blockquote>
                <?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
