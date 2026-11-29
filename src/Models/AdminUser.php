<?php

declare(strict_types=1);

namespace CocoConnect\Models;

/**
 * Administrator user role with marketplace moderation and management capabilities.
 */
final class AdminUser extends AbstractUser
{
    public function getRoleName(): string
    {
        return 'admin';
    }

    public function getMarketplaceNavItems(): array
    {
        return [
            ['path' => 'admin/dashboard.php', 'label' => 'Admin dashboard'],
            ['path' => 'admin/sellers.php', 'label' => 'Sellers'],
            ['path' => 'admin/products.php', 'label' => 'Products'],
            ['path' => 'admin/categories.php', 'label' => 'Categories'],
            ['path' => 'admin/orders.php', 'label' => 'Orders'],
        ];
    }

    public function getHomeAccountMenuItems(): array
    {
        return [
            ['path' => 'admin/dashboard.php', 'label' => 'Admin dashboard'],
            ['path' => 'admin/sellers.php', 'label' => 'Seller applications'],
            ['path' => 'admin/products.php', 'label' => 'Product approvals'],
            ['path' => 'admin/categories.php', 'label' => 'Categories'],
            ['path' => 'admin/orders.php', 'label' => 'Order management'],
        ];
    }

    public function canPlaceOrders(): bool
    {
        return false;
    }

    public function canWriteReview(): bool
    {
        return false;
    }
}
