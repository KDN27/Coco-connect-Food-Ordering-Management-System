<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use CocoConnect\Contracts\IdentifiableInterface;
use CocoConnect\Contracts\ValidatableInterface;

/**
 * Abstract base entity providing shared identity and timestamp state
 * for all domain models in CocoConnect.
 *
 * OOP Pillars:
 * - Abstraction: enforces validation and array serialization contracts on subclasses.
 * - Inheritance: centralizes common identity attributes and accessors.
 */
abstract class BaseEntity implements IdentifiableInterface, ValidatableInterface
{
    protected ?int $id = null;

    protected ?string $createdAt = null;

    public function __construct(?int $id = null, ?string $createdAt = null)
    {
        $this->id = $id;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;
}
