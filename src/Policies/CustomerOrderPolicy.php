<?php

declare(strict_types=1);

namespace CocoConnect\Policies;

/**
 * Transition rules permitted for customers (cancelling pending orders only).
 */
final class CustomerOrderPolicy extends AbstractOrderPolicy
{
    private const TRANSITIONS = [
        'Pending' => ['Cancelled'],
    ];

    protected function getTransitionMap(): array
    {
        return self::TRANSITIONS;
    }
}
