<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\Money;
use InvalidArgumentException;

/**
 * Domain entity representing an item in a customer's shopping cart.
 */
final class CartItem extends BaseEntity
{
    private int $userId;

    private int $productId;

    private int $quantity;

    private string $productName;

    private Money $unitPrice;

    private int $productStock;

    private string $productStatus;

    private string $sellerStatus;

    private string $businessName;

    public function __construct(
        int $userId,
        int $productId,
        int $quantity,
        string $productName = '',
        ?Money $unitPrice = null,
        int $productStock = 0,
        string $productStatus = 'pending',
        string $sellerStatus = 'pending',
        string $businessName = '',
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->userId = $userId;
        $this->productId = $productId;
        $this->quantity = $quantity;
        $this->productName = $productName;
        $this->unitPrice = $unitPrice ?? Money::zero();
        $this->productStock = $productStock;
        $this->productStatus = $productStatus;
        $this->sellerStatus = $sellerStatus;
        $this->businessName = $businessName;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getUnitPrice(): Money
    {
        return $this->unitPrice;
    }

    public function getProductStock(): int
    {
        return $this->productStock;
    }

    public function getBusinessName(): string
    {
        return $this->businessName;
    }

    public function isAvailable(): bool
    {
        return $this->productStatus === 'approved'
            && $this->sellerStatus === 'approved'
            && $this->productStock >= $this->quantity;
    }

    public function getLineTotal(): Money
    {
        return $this->unitPrice->multiply($this->quantity);
    }

    public function validate(): void
    {
        if ($this->quantity < 1 || $this->quantity > 999) {
            throw new InvalidArgumentException('Choose a quantity from 1 to 999.');
        }
    }

    public function toArray(): array
    {
        return [
            'cart_item_id' => $this->id,
            'user_id' => $this->userId,
            'product_id' => $this->productId,
            'quantity' => $this->quantity,
            'name' => $this->productName,
            'price' => $this->unitPrice->toDecimal(),
            'stock' => $this->productStock,
            'status' => $this->productStatus,
            'seller_status' => $this->sellerStatus,
            'business_name' => $this->businessName,
        ];
    }
}
