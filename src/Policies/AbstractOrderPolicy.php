<?php

declare(strict_types=1);

namespace CocoConnect\Policies;

use CocoConnect\Contracts\OrderActionPolicyInterface;

/**
 * Abstract base policy providing shared transition evaluation logic.
 *
 * Subclasses supply only their role-specific transition matrix via
 * getTransitionMap().
 */
abstract class AbstractOrderPolicy implements OrderActionPolicyInterface
{
    /**
     * @return array<string, string[]>
     */
    abstract protected function getTransitionMap(): array;

    public function getAllowedTransitions(string $currentStatus): array
    {
        return $this->getTransitionMap()[$currentStatus] ?? [];
    }

    public function canTransition(string $currentStatus, string $targetStatus): bool
    {
        return in_array($targetStatus, $this->getAllowedTransitions($currentStatus), true);
    }
}
