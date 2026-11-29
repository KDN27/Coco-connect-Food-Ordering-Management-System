<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\Money;
use InvalidArgumentException;

/**
 * Domain entity representing an individual line item within an Order.
 */
final class OrderItem extends BaseEntity
{
    private int $orderId;

    private int $productId;

    private int $sellerId;

    private string $productName;

    private int $quantity;

    private Money $unitPrice;

    private Money $lineTotal;

    private ?int $reviewId;

    public function __construct(
        int $orderId,
        int $productId,
        int $sellerId,
        string $productName,
        int $quantity,
        Money $unitPrice,
        Money $lineTotal,
        ?int $reviewId = null,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->orderId = $orderId;
        $this->productId = $productId;
        $this->sellerId = $sellerId;
        $this->productName = $productName;
        $this->quantity = $quantity;
        $this->unitPrice = $unitPrice;
        $this->lineTotal = $lineTotal;
        $this->reviewId = $reviewId;
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getSellerId(): int
    {
        return $this->sellerId;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getUnitPrice(): Money
    {
        return $this->unitPrice;
    }

    public function getLineTotal(): Money
    {
        return $this->lineTotal;
    }

    public function getReviewId(): ?int
    {
        return $this->reviewId;
    }

    public function hasBeenReviewed(): bool
    {
        return $this->reviewId !== null && $this->reviewId > 0;
    }

    public function validate(): void
    {
        if ($this->quantity < 1) {
            throw new InvalidArgumentException('Order item quantity must be at least 1.');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->orderId,
            'product_id' => $this->productId,
            'seller_id' => $this->sellerId,
            'product_name' => $this->productName,
            'quantity' => $this->quantity,
            'unit_price' => $this->unitPrice->toDecimal(),
            'line_total' => $this->lineTotal->toDecimal(),
            'review_id' => $this->reviewId,
        ];
    }
}
