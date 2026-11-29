<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;

/**
 * Displays the approved seller's dashboard summary.
 */
final class SellerDashboardController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('seller');
        $sellerId = $this->app->sellerService()->requireApprovedSellerId((int) $user->getId());

        $products = $this->app->products()->countGroupedByStatusForSeller($sellerId);
        $ordersTotal = $this->app->orders()->countBySeller($sellerId);

        $this->renderTemplate('Seller dashboard', $user, 'seller/dashboard.php', [
            'products' => $products,
            'ordersTotal' => $ordersTotal,
        ]);
    }
}
