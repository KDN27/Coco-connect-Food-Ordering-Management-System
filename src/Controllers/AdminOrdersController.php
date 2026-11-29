<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use CocoConnect\Policies\AdminOrderPolicy;
use RuntimeException;

/**
 * Handles administrator order monitoring and status transitions.
 */
final class AdminOrdersController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('admin');
        $policy = new AdminOrderPolicy();

        if ($this->isPost()) {
            $this->verifyCsrf();
            $orderId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);
            $newStatus = $_POST['status'] ?? '';
            $newStatus = is_string($newStatus) ? $newStatus : '';

            if (!$orderId || !in_array($newStatus, ['Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'], true)) {
                $this->flashRedirect('admin/orders.php', 'Invalid order update.', 'error');
            }

            try {
                $this->app->orderService()->transitionOrder(
                    (int) $orderId,
                    $newStatus,
                    $policy
                );
            } catch (RuntimeException $exception) {
                $this->flashRedirect('admin/orders.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('admin/orders.php', 'Order status updated.');
        }

        $orders = $this->app->orders()->getForAdmin(200);

        $this->renderTemplate('Order management', $user, 'admin/orders.php', [
            'orders' => $orders,
            'policy' => $policy,
        ]);
    }
}
