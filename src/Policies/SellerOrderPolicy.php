<?php

declare(strict_types=1);

namespace CocoConnect\Policies;

/**
 * Transition rules permitted for approved sellers managing their own orders.
 */
final class SellerOrderPolicy extends AbstractOrderPolicy
{
    private const TRANSITIONS = [
        'Pending' => ['Confirmed'],
        'Confirmed' => ['Processing'],
        'Processing' => ['Shipped'],
    ];

    protected function getTransitionMap(): array
    {
        return self::TRANSITIONS;
    }
}
