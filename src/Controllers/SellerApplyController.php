<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;

/**
 * Handles customer applications to become an approved CocoConnect seller.
 */
final class SellerApplyController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('customer');
        $sellerService = $this->app->sellerService();
        $rejectionReason = null;

        if ($user->getSellerStatus() === 'rejected') {
            $rejectionReason = $sellerService->getRejectionReason((int) $user->getId());
        }

        if ($this->isPost()) {
            $this->verifyCsrf();

            try {
                $result = $sellerService->submitApplication((int) $user->getId(), $_POST);
            } catch (InvalidArgumentException $exception) {
                $this->flashRedirect('seller/apply.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect($result['redirect'], $result['message'], $result['type']);
        }

        $this->renderTemplate('Seller application', $user, 'seller/apply.php', [
            'rejectionReason' => $rejectionReason,
        ]);
    }
}
