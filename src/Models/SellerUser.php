<?php

declare(strict_types=1);

namespace CocoConnect\Models;

/**
 * Seller user role whose access and navigation depend on administrator approval.
 *
 * OOP Pillar: Polymorphism
 * - Overrides canAccessRole(), getMarketplaceNavItems(), and getHomeAccountMenuItems()
 *   so unapproved sellers are automatically restricted without branching in callers.
 */
final class SellerUser extends AbstractUser
{
    public function getRoleName(): string
    {
        return 'seller';
    }

    public function isApproved(): bool
    {
        return $this->sellerStatus === 'approved';
    }

    public function canAccessRole(string $requiredRole): bool
    {
        return parent::canAccessRole($requiredRole) && $this->isApproved();
    }

    public function getMarketplaceNavItems(): array
    {
        if (!$this->isApproved()) {
            return [];
        }

        return [
            ['path' => 'seller/dashboard.php', 'label' => 'Seller dashboard'],
            ['path' => 'seller/products.php', 'label' => 'Products'],
            ['path' => 'seller/orders.php', 'label' => 'Orders'],
            ['path' => 'customer/cart.php', 'label' => 'Cart'],
        ];
    }

    public function getHomeAccountMenuItems(): array
    {
        if (!$this->isApproved()) {
            return [];
        }

        return [
            ['path' => 'seller/dashboard.php', 'label' => 'Seller dashboard'],
            ['path' => 'seller/products.php', 'label' => 'Product management'],
            ['path' => 'seller/orders.php', 'label' => 'Seller orders'],
        ];
    }

    public function canPlaceOrders(): bool
    {
        return $this->isApproved();
    }

    public function canWriteReview(): bool
    {
        return false;
    }
}
