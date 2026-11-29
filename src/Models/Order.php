<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Contracts\OrderActionPolicyInterface;
use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\Money;
use InvalidArgumentException;

/**
 * Domain entity representing a customer order tied to a single seller.
 */
final class Order extends BaseEntity
{
    private string $orderNumber;

    private int $customerId;

    private int $sellerId;

    private string $status;

    private string $paymentMethod;

    private string $paymentStatus;

    private string $recipientName;

    private string $phone;

    private string $addressLine;

    private ?string $barangay;

    private string $city;

    private string $province;

    private ?string $postalCode;

    private Money $subtotal;

    private Money $deliveryFee;

    private Money $totalAmount;

    private ?string $customerNote;

    private ?string $customerName;

    private ?string $businessName;

    /** @var OrderItem[] */
    private array $items = [];

    public function __construct(
        string $orderNumber,
        int $customerId,
        int $sellerId,
        string $status,
        string $paymentMethod,
        string $paymentStatus,
        string $recipientName,
        string $phone,
        string $addressLine,
        ?string $barangay,
        string $city,
        string $province,
        ?string $postalCode,
        Money $subtotal,
        Money $deliveryFee,
        Money $totalAmount,
        ?string $customerNote = null,
        ?string $customerName = null,
        ?string $businessName = null,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->orderNumber = $orderNumber;
        $this->customerId = $customerId;
        $this->sellerId = $sellerId;
        $this->status = $status;
        $this->paymentMethod = $paymentMethod;
        $this->paymentStatus = $paymentStatus;
        $this->recipientName = trim($recipientName);
        $this->phone = trim($phone);
        $this->addressLine = trim($addressLine);
        $this->barangay = $barangay !== null && trim($barangay) !== '' ? trim($barangay) : null;
        $this->city = trim($city);
        $this->province = trim($province);
        $this->postalCode = $postalCode !== null && trim($postalCode) !== '' ? trim($postalCode) : null;
        $this->subtotal = $subtotal;
        $this->deliveryFee = $deliveryFee;
        $this->totalAmount = $totalAmount;
        $this->customerNote = $customerNote !== null && trim($customerNote) !== '' ? trim($customerNote) : null;
        $this->customerName = $customerName;
        $this->businessName = $businessName;
    }

    public static function generateOrderNumber(): string
    {
        return 'CC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(5)));
    }

    public function getOrderNumber(): string
    {
        return $this->orderNumber;
    }

    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    public function getSellerId(): int
    {
        return $this->sellerId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    public function getPaymentStatus(): string
    {
        return $this->paymentStatus;
    }

    public function getRecipientName(): string
    {
        return $this->recipientName;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getAddressLine(): string
    {
        return $this->addressLine;
    }

    public function getBarangay(): ?string
    {
        return $this->barangay;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getProvince(): string
    {
        return $this->province;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function getSubtotal(): Money
    {
        return $this->subtotal;
    }

    public function getDeliveryFee(): Money
    {
        return $this->deliveryFee;
    }

    public function getTotalAmount(): Money
    {
        return $this->totalAmount;
    }

    public function getCustomerNote(): ?string
    {
        return $this->customerNote;
    }

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function getBusinessName(): ?string
    {
        return $this->businessName;
    }

    /**
     * @param OrderItem[] $items
     */
    public function setItems(array $items): void
    {
        $this->items = $items;
    }

    /**
     * @return OrderItem[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Evaluates allowed transitions polymorphically via the injected policy.
     *
     * @return string[]
     */
    public function getAllowedTransitions(OrderActionPolicyInterface $policy): array
    {
        return $policy->getAllowedTransitions($this->status);
    }

    public function canTransitionUsing(OrderActionPolicyInterface $policy, string $targetStatus): bool
    {
        return $policy->canTransition($this->status, $targetStatus);
    }

    public function validate(): void
    {
        if (
            mb_strlen($this->recipientName, 'UTF-8') < 2 ||
            mb_strlen($this->recipientName, 'UTF-8') > 150 ||
            $this->phone === '' ||
            mb_strlen($this->phone, 'UTF-8') > 32 ||
            $this->addressLine === '' ||
            mb_strlen($this->addressLine, 'UTF-8') > 255 ||
            ($this->barangay !== null && mb_strlen($this->barangay, 'UTF-8') > 100) ||
            $this->city === '' ||
            mb_strlen($this->city, 'UTF-8') > 100 ||
            $this->province === '' ||
            mb_strlen($this->province, 'UTF-8') > 100 ||
            ($this->postalCode !== null && mb_strlen($this->postalCode, 'UTF-8') > 20) ||
            ($this->customerNote !== null && mb_strlen($this->customerNote, 'UTF-8') > 5000) ||
            !in_array($this->paymentMethod, ['Cash on Delivery', 'Simulated Payment'], true)
        ) {
            throw new InvalidArgumentException('Check the delivery details and choose an available payment method.');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->orderNumber,
            'customer_id' => $this->customerId,
            'seller_id' => $this->sellerId,
            'status' => $this->status,
            'payment_method' => $this->paymentMethod,
            'payment_status' => $this->paymentStatus,
            'recipient_name' => $this->recipientName,
            'phone' => $this->phone,
            'address_line' => $this->addressLine,
            'barangay' => $this->barangay,
            'city' => $this->city,
            'province' => $this->province,
            'postal_code' => $this->postalCode,
            'subtotal' => $this->subtotal->toDecimal(),
            'delivery_fee' => $this->deliveryFee->toDecimal(),
            'total_amount' => $this->totalAmount->toDecimal(),
            'customer_note' => $this->customerNote,
            'customer_name' => $this->customerName,
            'business_name' => $this->businessName,
            'created_at' => $this->createdAt,
        ];
    }
}
