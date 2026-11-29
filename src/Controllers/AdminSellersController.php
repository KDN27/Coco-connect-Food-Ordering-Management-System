<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use RuntimeException;

/**
 * Handles administrator review of pending seller applications.
 */
final class AdminSellersController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('admin');

        if ($this->isPost()) {
            $this->verifyCsrf();

            $sellerId = filter_var($_POST['seller_id'] ?? null, FILTER_VALIDATE_INT);
            $action = $_POST['action'] ?? '';
            $action = is_string($action) ? $action : '';
            $reason = $_POST['rejection_reason'] ?? '';
            $reason = is_string($reason) ? trim($reason) : '';

            if (!$sellerId || ($action !== 'approve' && $action !== 'reject') || mb_strlen($reason, 'UTF-8') > 500) {
                $this->flashRedirect('admin/sellers.php', 'Invalid application action or rejection reason.', 'error');
            }

            try {
                $newStatus = $this->app->sellerService()->reviewApplication(
                    (int) $sellerId,
                    $action,
                    (int) $user->getId(),
                    $reason
                );
            } catch (RuntimeException $exception) {
                $this->flashRedirect('admin/sellers.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('admin/sellers.php', 'Seller application ' . $newStatus . '.');
        }

        $applications = $this->app->sellers()->getPendingApplications();

        $this->renderTemplate('Seller applications', $user, 'admin/sellers.php', [
            'applications' => $applications,
        ]);
    }
}
