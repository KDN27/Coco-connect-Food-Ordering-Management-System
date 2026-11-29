<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-panel">
    <?php if ($user->getSellerStatus() === 'pending'): ?>
        <p>Your application is awaiting administrator review. You can return to this page to check its status.</p>
    <?php else: ?>
        <p>Submit your business details. Your account will remain a customer account until an administrator approves the application.</p>
        <?php if ($user->getSellerStatus() === 'rejected'): ?>
            <p class="market-flash error">Previous application: <?= $view->escape(is_string($rejectionReason) && $rejectionReason !== '' ? $rejectionReason : 'Not approved') ?></p>
        <?php endif; ?>
        <form class="market-form" method="post" action="<?= $view->escape($view->url('seller/apply.php')) ?>">
            <?= $view->csrfField() ?>
            <label>Business name
                <input name="business_name" required minlength="2" maxlength="150">
            </label>
            <label>Business description
                <textarea name="business_description" maxlength="60000"></textarea>
            </label>
            <label>Contact phone
                <input name="contact_phone" maxlength="32">
            </label>
            <label>Address
                <input name="address_line" maxlength="255">
            </label>
            <label>Barangay
                <input name="barangay" maxlength="100">
            </label>
            <label>City
                <input name="city" required maxlength="100" value="San Pablo City">
            </label>
            <label>Province
                <input name="province" required maxlength="100" value="Laguna">
            </label>
            <button class="market-button" type="submit">Submit application</button>
        </form>
    <?php endif; ?>
</section>
