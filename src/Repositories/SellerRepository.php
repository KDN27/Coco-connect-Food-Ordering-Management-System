<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Models\SellerProfile;

/**
 * Persistence repository for seller profiles and applications.
 */
final class SellerRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'sellers';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return new SellerProfile(
            (int) $row['user_id'],
            (string) $row['business_name'],
            isset($row['business_description']) && is_string($row['business_description']) ? $row['business_description'] : null,
            isset($row['contact_phone']) && is_string($row['contact_phone']) ? $row['contact_phone'] : null,
            isset($row['address_line']) && is_string($row['address_line']) ? $row['address_line'] : null,
            isset($row['barangay']) && is_string($row['barangay']) ? $row['barangay'] : null,
            (string) ($row['city'] ?? ''),
            (string) ($row['province'] ?? ''),
            (string) ($row['status'] ?? 'pending'),
            isset($row['reviewed_by']) ? (int) $row['reviewed_by'] : null,
            isset($row['reviewed_at']) && is_string($row['reviewed_at']) ? $row['reviewed_at'] : null,
            isset($row['rejection_reason']) && is_string($row['rejection_reason']) ? $row['rejection_reason'] : null,
            isset($row['full_name']) && is_string($row['full_name']) ? $row['full_name'] : null,
            isset($row['email']) && is_string($row['email']) ? $row['email'] : null,
            isset($row['id']) ? (int) $row['id'] : null,
            isset($row['created_at']) && is_string($row['created_at']) ? $row['created_at'] : null
        );
    }

    public function findByUserId(int $userId): ?SellerProfile
    {
        $row = $this->fetchOne(
            'SELECT * FROM sellers WHERE user_id = :user_id LIMIT 1',
            ['user_id' => $userId]
        );

        if ($row === null) {
            return null;
        }

        /** @var SellerProfile */
        return $this->hydrate($row);
    }

    public function findApprovedSellerIdByUserId(int $userId): ?int
    {
        $row = $this->fetchOne(
            'SELECT id FROM sellers WHERE user_id = :user_id AND status = :status LIMIT 1',
            [
                'user_id' => $userId,
                'status' => 'approved',
            ]
        );

        return $row !== null ? (int) $row['id'] : null;
    }

    public function findPendingByIdForUpdate(int $sellerId): ?SellerProfile
    {
        $row = $this->fetchOne(
            "SELECT * FROM sellers WHERE id = :id AND status = 'pending' FOR UPDATE",
            ['id' => $sellerId]
        );

        if ($row === null) {
            return null;
        }

        /** @var SellerProfile */
        return $this->hydrate($row);
    }

    /**
     * @return SellerProfile[]
     */
    public function getPendingApplications(): array
    {
        $rows = $this->fetchAll(
            "SELECT sellers.id, sellers.user_id, sellers.business_name, sellers.business_description,
                    sellers.contact_phone, sellers.address_line, sellers.barangay, sellers.city, sellers.province,
                    sellers.status, sellers.created_at, users.full_name, users.email
             FROM sellers
             JOIN users ON users.id = sellers.user_id
             WHERE sellers.status = 'pending'
             ORDER BY sellers.created_at ASC"
        );

        return array_map(fn (array $row): SellerProfile => $this->hydrate($row), $rows);
    }

    public function countPending(): int
    {
        return (int) $this->fetchScalar("SELECT COUNT(*) FROM sellers WHERE status = 'pending'");
    }

    public function createApplication(SellerProfile $seller): int
    {
        $this->executeStatement(
            'INSERT INTO sellers
                (user_id, business_name, business_description, contact_phone, address_line, barangay, city, province)
             VALUES
                (:user_id, :business_name, :business_description, :contact_phone, :address_line, :barangay, :city, :province)',
            [
                'user_id' => $seller->getUserId(),
                'business_name' => $seller->getBusinessName(),
                'business_description' => $seller->getBusinessDescription(),
                'contact_phone' => $seller->getContactPhone(),
                'address_line' => $seller->getAddressLine(),
                'barangay' => $seller->getBarangay(),
                'city' => $seller->getCity(),
                'province' => $seller->getProvince(),
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function resubmitApplication(SellerProfile $seller): void
    {
        $this->executeStatement(
            "UPDATE sellers
             SET business_name = :business_name,
                 business_description = :business_description,
                 contact_phone = :contact_phone,
                 address_line = :address_line,
                 barangay = :barangay,
                 city = :city,
                 province = :province,
                 status = 'pending',
                 reviewed_by = NULL,
                 reviewed_at = NULL,
                 rejection_reason = NULL
             WHERE id = :id AND user_id = :user_id",
            [
                'business_name' => $seller->getBusinessName(),
                'business_description' => $seller->getBusinessDescription(),
                'contact_phone' => $seller->getContactPhone(),
                'address_line' => $seller->getAddressLine(),
                'barangay' => $seller->getBarangay(),
                'city' => $seller->getCity(),
                'province' => $seller->getProvince(),
                'id' => $seller->getId(),
                'user_id' => $seller->getUserId(),
            ]
        );
    }

    public function updateReviewDecision(int $sellerId, string $status, int $reviewerId, ?string $reason): bool
    {
        return $this->executeStatement(
            'UPDATE sellers
             SET status = :status,
                 reviewed_by = :reviewed_by,
                 reviewed_at = CURRENT_TIMESTAMP,
                 rejection_reason = :rejection_reason
             WHERE id = :id AND status = :pending',
            [
                'status' => $status,
                'reviewed_by' => $reviewerId,
                'rejection_reason' => $reason,
                'id' => $sellerId,
                'pending' => 'pending',
            ]
        ) === 1;
    }
}
