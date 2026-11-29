<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use CocoConnect\Policies\SellerOrderPolicy;
use RuntimeException;

/**
 * Handles viewing and fulfilling orders belonging to an approved seller.
 */
final class SellerOrdersController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('seller');
        $sellerId = $this->app->sellerService()->requireApprovedSellerId((int) $user->getId());
        $policy = new SellerOrderPolicy();

        if ($this->isPost()) {
            $this->verifyCsrf();
            $orderId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);
            $newStatus = $_POST['status'] ?? '';
            $newStatus = is_string($newStatus) ? $newStatus : '';

            if (!$orderId || !in_array($newStatus, ['Confirmed', 'Processing', 'Shipped'], true)) {
                $this->flashRedirect('seller/orders.php', 'Invalid order update.', 'error');
            }

            try {
                $this->app->orderService()->transitionOrder(
                    (int) $orderId,
                    $newStatus,
                    $policy,
                    null,
                    $sellerId,
                    'That order cannot move to the requested status.',
                    'The order changed before the update could be saved.'
                );
            } catch (RuntimeException $exception) {
                $this->flashRedirect('seller/orders.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('seller/orders.php', 'Order status updated.');
        }

        $orders = $this->app->orders()->getForSeller($sellerId);

        $this->renderTemplate('Seller orders', $user, 'seller/orders.php', [
            'orders' => $orders,
            'policy' => $policy,
        ]);
    }
}
