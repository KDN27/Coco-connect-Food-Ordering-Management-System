<?php

declare(strict_types=1);

namespace CocoConnect\Policies;

/**
 * Transition rules permitted for marketplace administrators.
 */
final class AdminOrderPolicy extends AbstractOrderPolicy
{
    private const TRANSITIONS = [
        'Pending' => ['Confirmed', 'Cancelled'],
        'Confirmed' => ['Processing', 'Cancelled'],
        'Processing' => ['Shipped', 'Cancelled'],
        'Shipped' => ['Delivered'],
    ];

    protected function getTransitionMap(): array
    {
        return self::TRANSITIONS;
    }
}
