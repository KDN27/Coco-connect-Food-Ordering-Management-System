<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Core\BaseEntity;
use InvalidArgumentException;

/**
 * Domain entity representing a verified customer review on a delivered product.
 */
final class Review extends BaseEntity
{
    private int $customerId;

    private int $productId;

    private int $orderId;

    private int $rating;

    private string $body;

    private ?string $customerName;

    public function __construct(
        int $customerId,
        int $productId,
        int $orderId,
        int $rating,
        string $body,
        ?string $customerName = null,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->customerId = $customerId;
        $this->productId = $productId;
        $this->orderId = $orderId;
        $this->rating = $rating;
        $this->body = trim($body);
        $this->customerName = $customerName;
    }

    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function validate(): void
    {
        if (
            $this->rating < 1 ||
            $this->rating > 5 ||
            mb_strlen($this->body, 'UTF-8') < 3 ||
            mb_strlen($this->body, 'UTF-8') > 60000
        ) {
            throw new InvalidArgumentException('Provide a rating from 1 to 5 and a review of at least 3 characters.');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'product_id' => $this->productId,
            'order_id' => $this->orderId,
            'rating' => $this->rating,
            'body' => $this->body,
            'customer_name' => $this->customerName,
            'created_at' => $this->createdAt,
        ];
    }
}
