<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Core\BaseEntity;
use InvalidArgumentException;

/**
 * Domain entity representing a local seller profile and application.
 */
final class SellerProfile extends BaseEntity
{
    private int $userId;

    private string $businessName;

    private ?string $businessDescription;

    private ?string $contactPhone;

    private ?string $addressLine;

    private ?string $barangay;

    private string $city;

    private string $province;

    private string $status;

    private ?int $reviewedBy;

    private ?string $reviewedAt;

    private ?string $rejectionReason;

    private ?string $applicantName;

    private ?string $applicantEmail;

    public function __construct(
        int $userId,
        string $businessName,
        ?string $businessDescription,
        ?string $contactPhone,
        ?string $addressLine,
        ?string $barangay,
        string $city,
        string $province,
        string $status = 'pending',
        ?int $reviewedBy = null,
        ?string $reviewedAt = null,
        ?string $rejectionReason = null,
        ?string $applicantName = null,
        ?string $applicantEmail = null,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->userId = $userId;
        $this->businessName = trim($businessName);
        $this->businessDescription = $businessDescription !== null && trim($businessDescription) !== ''
            ? trim($businessDescription)
            : null;
        $this->contactPhone = $contactPhone !== null && trim($contactPhone) !== ''
            ? trim($contactPhone)
            : null;
        $this->addressLine = $addressLine !== null && trim($addressLine) !== ''
            ? trim($addressLine)
            : null;
        $this->barangay = $barangay !== null && trim($barangay) !== ''
            ? trim($barangay)
            : null;
        $this->city = trim($city);
        $this->province = trim($province);
        $this->status = $status;
        $this->reviewedBy = $reviewedBy;
        $this->reviewedAt = $reviewedAt;
        $this->rejectionReason = $rejectionReason;
        $this->applicantName = $applicantName;
        $this->applicantEmail = $applicantEmail;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getBusinessName(): string
    {
        return $this->businessName;
    }

    public function getBusinessDescription(): ?string
    {
        return $this->businessDescription;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    public function getAddressLine(): ?string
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }

    public function getApplicantName(): ?string
    {
        return $this->applicantName;
    }

    public function getApplicantEmail(): ?string
    {
        return $this->applicantEmail;
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function getFormattedAddress(): string
    {
        return implode(', ', array_filter([
            $this->addressLine,
            $this->barangay,
            $this->city,
            $this->province,
        ], static fn (?string $part): bool => $part !== null && $part !== ''));
    }

    public function validate(): void
    {
        if (
            mb_strlen($this->businessName, 'UTF-8') < 2 ||
            mb_strlen($this->businessName, 'UTF-8') > 150 ||
            $this->city === '' ||
            mb_strlen($this->city, 'UTF-8') > 100 ||
            $this->province === '' ||
            mb_strlen($this->province, 'UTF-8') > 100 ||
            ($this->contactPhone !== null && mb_strlen($this->contactPhone, 'UTF-8') > 32) ||
            ($this->addressLine !== null && mb_strlen($this->addressLine, 'UTF-8') > 255) ||
            ($this->barangay !== null && mb_strlen($this->barangay, 'UTF-8') > 100)
        ) {
            throw new InvalidArgumentException('Check the required fields and their length limits.');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'business_name' => $this->businessName,
            'business_description' => $this->businessDescription,
            'contact_phone' => $this->contactPhone,
            'address_line' => $this->addressLine,
            'barangay' => $this->barangay,
            'city' => $this->city,
            'province' => $this->province,
            'status' => $this->status,
            'reviewed_by' => $this->reviewedBy,
            'reviewed_at' => $this->reviewedAt,
            'rejection_reason' => $this->rejectionReason,
            'full_name' => $this->applicantName,
            'email' => $this->applicantEmail,
            'created_at' => $this->createdAt,
        ];
    }
}
