<?php

declare(strict_types=1);

namespace CocoConnect\Models;

/**
 * Customer user role with shopping, ordering, reviewing, and seller-application capabilities.
 */
final class CustomerUser extends AbstractUser
{
    public function getRoleName(): string
    {
        return 'customer';
    }

    public function getMarketplaceNavItems(): array
    {
        return [
            ['path' => 'customer/dashboard.php', 'label' => 'Customer dashboard'],
            ['path' => 'customer/cart.php', 'label' => 'Cart'],
            ['path' => 'customer/orders.php', 'label' => 'Orders'],
            ['path' => 'seller/apply.php', 'label' => 'Seller application'],
        ];
    }

    public function getHomeAccountMenuItems(): array
    {
        return [
            ['path' => 'customer/dashboard.php', 'label' => 'Customer dashboard'],
            ['path' => 'seller/apply.php', 'label' => 'Seller application'],
            ['path' => 'customer/cart.php', 'label' => 'Cart'],
            ['path' => 'customer/orders.php', 'label' => 'Orders'],
        ];
    }

    public function canPlaceOrders(): bool
    {
        return true;
    }

    public function canWriteReview(): bool
    {
        return true;
    }
}
