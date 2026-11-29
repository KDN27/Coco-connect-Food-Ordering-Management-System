<?php

declare(strict_types=1);

namespace CocoConnect\Contracts;

/**
 * Contract for domain entities capable of self-validation.
 */
interface ValidatableInterface
{
    /**
     * Validates entity invariants and throws InvalidArgumentException on failure.
     */
    public function validate(): void;
}
