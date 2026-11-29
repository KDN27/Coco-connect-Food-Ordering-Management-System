<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;

/**
 * Displays marketplace summary metrics for administrators.
 */
final class AdminDashboardController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('admin');

        $counts = [
            'pending sellers' => $this->app->sellers()->countPending(),
            'pending products' => $this->app->products()->countPending(),
            'orders' => $this->app->orders()->countAll(),
            'customers' => $this->app->users()->countCustomers(),
        ];

        $this->renderTemplate('Admin dashboard', $user, 'admin/dashboard.php', [
            'counts' => $counts,
        ]);
    }
}
