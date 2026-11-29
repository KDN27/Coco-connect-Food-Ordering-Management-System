<?php

declare(strict_types=1);

namespace CocoConnect\Contracts;

/**
 * Polymorphic policy interface governing allowed order status transitions.
 *
 * Allows OrderService and views to evaluate order workflows uniformly across
 * Admin, Seller, and Customer actors without hardcoded role switch blocks.
 */
interface OrderActionPolicyInterface
{
    /**
     * @return string[]
     */
    public function getAllowedTransitions(string $currentStatus): array;

    public function canTransition(string $currentStatus, string $targetStatus): bool;
}
