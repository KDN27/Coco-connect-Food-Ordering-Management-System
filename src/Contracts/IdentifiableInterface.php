<?php

declare(strict_types=1);

namespace CocoConnect\Contracts;

/**
 * Contract for domain entities that have an integer database identifier.
 */
interface IdentifiableInterface
{
    public function getId(): ?int;
}
