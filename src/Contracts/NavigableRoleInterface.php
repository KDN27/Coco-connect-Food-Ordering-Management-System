<?php

declare(strict_types=1);

namespace CocoConnect\Contracts;

/**
 * Polymorphic contract defining role-specific permissions and navigation menus.
 *
 * Each concrete user role (Customer, Seller, Admin) provides its own
 * implementation of access rules and navigation items.
 */
interface NavigableRoleInterface
{
    public function getRoleName(): string;

    public function canAccessRole(string $requiredRole): bool;

    /**
     * Navigation links shown in the shared marketplace header.
     *
     * @return array<int, array{path: string, label: string}>
     */
    public function getMarketplaceNavItems(): array;

    /**
     * Dropdown links shown under "My account" on the landing page.
     *
     * @return array<int, array{path: string, label: string}>
     */
    public function getHomeAccountMenuItems(): array;

    public function canPlaceOrders(): bool;

    public function canWriteReview(): bool;
}
