<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\Money;
use InvalidArgumentException;

/**
 * Domain entity representing a coconut product listing.
 */
final class Product extends BaseEntity
{
    private int $sellerId;

    private int $categoryId;

    private string $name;

    private string $description;

    private ?string $imagePath;

    private string $priceRaw;

    private Money $price;

    private int $stock;

    private string $status;

    private ?string $rejectionReason;

    private ?string $categoryName;

    private ?string $businessName;

    private int $reviewCount;

    private ?float $averageRating;

    public function __construct(
        int $sellerId,
        int $categoryId,
        string $name,
        string $description,
        string $priceRaw,
        int $stock,
        ?string $imagePath = null,
        string $status = 'pending',
        ?string $rejectionReason = null,
        ?string $categoryName = null,
        ?string $businessName = null,
        int $reviewCount = 0,
        ?float $averageRating = null,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->sellerId = $sellerId;
        $this->categoryId = $categoryId;
        $this->name = trim($name);
        $this->description = trim($description);
        $trimmedImg = $imagePath !== null ? trim($imagePath) : '';
        $this->imagePath = $trimmedImg !== '' ? $trimmedImg : null;
        $this->priceRaw = trim($priceRaw);
        $this->price = preg_match('/\A\d{1,10}(?:\.\d{1,2})?\z/', $this->priceRaw) === 1
            ? Money::fromDecimal($this->priceRaw)
            : Money::zero();
        $this->stock = $stock;
        $this->status = $status;
        $this->rejectionReason = $rejectionReason;
        $this->categoryName = $categoryName;
        $this->businessName = $businessName;
        $this->reviewCount = $reviewCount;
        $this->averageRating = $averageRating;
    }

    public function getSellerId(): int
    {
        return $this->sellerId;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function getPriceRaw(): string
    {
        return $this->priceRaw;
    }

    public function getPrice(): Money
    {
        return $this->price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }

    public function getCategoryName(): ?string
    {
        return $this->categoryName;
    }

    public function getBusinessName(): ?string
    {
        return $this->businessName;
    }

    public function getReviewCount(): int
    {
        return $this->reviewCount;
    }

    public function getAverageRating(): ?float
    {
        return $this->averageRating;
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function validate(): void
    {
        if (
            mb_strlen($this->name, 'UTF-8') < 2 ||
            mb_strlen($this->name, 'UTF-8') > 150 ||
            $this->description === '' ||
            mb_strlen($this->description, 'UTF-8') > 60000 ||
            preg_match('/\A\d{1,10}(?:\.\d{1,2})?\z/', $this->priceRaw) !== 1 ||
            (float) $this->priceRaw <= 0 ||
            $this->stock < 0 ||
            $this->categoryId <= 0 ||
            ($this->imagePath !== null && (
                strlen($this->imagePath) > 255 ||
                preg_match('/\A[a-zA-Z0-9_.\/-]+\z/', $this->imagePath) !== 1 ||
                str_contains($this->imagePath, '..') ||
                str_starts_with($this->imagePath, '/')
            ))
        ) {
            throw new InvalidArgumentException('Check the product fields and use a local relative image path.');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'seller_id' => $this->sellerId,
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'description' => $this->description,
            'image_path' => $this->imagePath,
            'price' => $this->priceRaw,
            'stock' => $this->stock,
            'status' => $this->status,
            'rejection_reason' => $this->rejectionReason,
            'category_name' => $this->categoryName,
            'business_name' => $this->businessName,
            'review_count' => $this->reviewCount,
            'average_rating' => $this->averageRating,
            'created_at' => $this->createdAt,
        ];
    }
}
