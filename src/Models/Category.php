<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Core\BaseEntity;
use InvalidArgumentException;

/**
 * Domain entity representing a marketplace product category.
 */
final class Category extends BaseEntity
{
    private string $name;

    private string $slug;

    private ?string $description;

    private bool $isActive;

    public function __construct(
        string $name,
        ?string $slug = null,
        ?string $description = null,
        bool $isActive = true,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->name = trim($name);
        $this->slug = $slug !== null ? $slug : self::generateSlug($this->name);
        $trimmedDesc = $description !== null ? trim($description) : '';
        $this->description = $trimmedDesc !== '' ? $trimmedDesc : null;
        $this->isActive = $isActive;
    }

    public static function generateSlug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';

        return trim($slug, '-');
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function validate(): void
    {
        if (
            mb_strlen($this->name, 'UTF-8') < 2 ||
            mb_strlen($this->name, 'UTF-8') > 100 ||
            $this->slug === '' ||
            strlen($this->slug) > 120 ||
            ($this->description !== null && mb_strlen($this->description, 'UTF-8') > 60000)
        ) {
            throw new InvalidArgumentException('Provide a valid category name and description.');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_active' => $this->isActive ? 1 : 0,
            'created_at' => $this->createdAt,
        ];
    }
}
