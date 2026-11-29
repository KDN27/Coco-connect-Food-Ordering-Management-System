<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if (!$canCheckout): ?>
    <p class="market-panel">Your cart is empty or contains unavailable items. <a href="<?= $view->escape($view->url('customer/cart.php')) ?>">Review your cart</a>.</p>
<?php else: ?>
    <section class="market-panel">
        <h2>Items</h2>
        <ul>
            <?php foreach ($cartItems as $item): ?>
                <li><?= $item->getQuantity() ?> × <?= $view->escape($item->getProductName()) ?> from <?= $view->escape($item->getBusinessName()) ?> — ₱<?= $view->escape($view->money($item->getUnitPrice())) ?> each</li>
            <?php endforeach; ?>
        </ul>
        <p class="market-muted">A separate order will be created for each seller in your cart.</p>
    </section>
    <section class="market-panel">
        <form class="market-form" method="post" action="<?= $view->escape($view->url('customer/checkout.php')) ?>">
            <?= $view->csrfField() ?>
            <label>Recipient name <input name="recipient_name" required maxlength="150" value="<?= $view->escape($user->getFullName()) ?>"></label>
            <label>Phone <input name="phone" required maxlength="32"></label>
            <label>Address <input name="address_line" required maxlength="255"></label>
            <label>Barangay <input name="barangay" maxlength="100"></label>
            <label>City <input name="city" required maxlength="100" value="San Pablo City"></label>
            <label>Province <input name="province" required maxlength="100" value="Laguna"></label>
            <label>Postal code <input name="postal_code" maxlength="20"></label>
            <label>Note for seller <textarea name="customer_note" maxlength="5000"></textarea></label>
            <label>Payment method
                <select name="payment_method" required>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                    <option value="Simulated Payment">Simulated Payment</option>
                </select>
            </label>
            <button class="market-button" type="submit">Place order</button>
        </form>
    </section>
<?php endif; ?>
