<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<?php if ($applications === []): ?>
    <p class="market-panel">There are no pending seller applications.</p>
<?php else: ?>
    <?php foreach ($applications as $application): ?>
        <section class="market-panel">
            <h2><?= $view->escape($application->getBusinessName()) ?></h2>
            <p><?= $view->escape((string) $application->getApplicantName()) ?> · <?= $view->escape((string) $application->getApplicantEmail()) ?></p>
            <p><?= nl2br($view->escape((string) ($application->getBusinessDescription() ?? ''))) ?></p>
            <p><?= $view->escape($application->getFormattedAddress()) ?></p>
            <p>Phone: <?= $view->escape((string) ($application->getContactPhone() ?? 'Not provided')) ?></p>
            <div class="market-actions">
                <form method="post" action="<?= $view->escape($view->url('admin/sellers.php')) ?>">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="seller_id" value="<?= (int) $application->getId() ?>">
                    <input type="hidden" name="action" value="approve">
                    <button class="market-button" type="submit">Approve</button>
                </form>
                <form class="market-form" method="post" action="<?= $view->escape($view->url('admin/sellers.php')) ?>">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="seller_id" value="<?= (int) $application->getId() ?>">
                    <input type="hidden" name="action" value="reject">
                    <label>Reason (optional)
                        <input name="rejection_reason" maxlength="500">
                    </label>
                    <button class="market-button secondary" type="submit">Reject</button>
                </form>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
