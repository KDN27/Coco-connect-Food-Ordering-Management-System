<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use CocoConnect\Policies\CustomerOrderPolicy;
use RuntimeException;

/**
 * Displays a buyer's order history and handles pending order cancellation.
 */
final class CustomerOrdersController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole(['customer', 'seller']);
        $policy = new CustomerOrderPolicy();

        if ($this->isPost()) {
            $this->verifyCsrf();
            $action = $_POST['action'] ?? '';
            $action = is_string($action) ? $action : '';
            $orderId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);

            if ($action !== 'cancel' || !$orderId) {
                $this->flashRedirect('customer/orders.php', 'Invalid order action.', 'error');
            }

            try {
                $this->app->orderService()->transitionOrder(
                    (int) $orderId,
                    'Cancelled',
                    $policy,
                    (int) $user->getId(),
                    null,
                    'Only pending orders can be cancelled by the customer.',
                    'The order changed while you were cancelling it.',
                    'The order could not be cancelled. Please try again.'
                );
            } catch (RuntimeException $exception) {
                $this->flashRedirect('customer/orders.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('customer/orders.php', 'Order cancelled and stock restored.');
        }

        $orders = $this->app->orders()->getForCustomer((int) $user->getId());

        $this->renderTemplate('Your orders', $user, 'customer/orders.php', [
            'orders' => $orders,
            'policy' => $policy,
        ]);
    }
}
