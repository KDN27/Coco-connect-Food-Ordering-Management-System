<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;

/**
 * Displays the customer dashboard overview and recent orders.
 */
final class CustomerDashboardController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('customer');
        $orders = $this->app->orders()->getRecentForCustomer((int) $user->getId(), 5);

        $this->renderTemplate('Customer dashboard', $user, 'customer/dashboard.php', [
            'orders' => $orders,
        ]);
    }
}
