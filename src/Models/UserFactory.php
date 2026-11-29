<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use InvalidArgumentException;

/**
 * Factory encapsulating polymorphic instantiation of concrete user subclasses.
 */
final class UserFactory
{
    /**
     * @param array<string, mixed> $row
     */
    public static function fromDatabaseRow(array $row): AbstractUser
    {
        $id = isset($row['id']) ? (int) $row['id'] : null;
        $fullName = (string) ($row['name'] ?? $row['full_name'] ?? '');
        $email = (string) ($row['email'] ?? '');
        $passwordHash = (string) ($row['password_hash'] ?? '');
        $role = (string) ($row['role'] ?? 'customer');
        $sellerStatus = isset($row['seller_status']) && is_string($row['seller_status'])
            ? $row['seller_status']
            : null;
        $createdAt = isset($row['created_at']) && is_string($row['created_at'])
            ? $row['created_at']
            : null;

        return match ($role) {
            'customer' => new CustomerUser($fullName, $email, $passwordHash, $sellerStatus, $id, $createdAt),
            'seller' => new SellerUser($fullName, $email, $passwordHash, $sellerStatus, $id, $createdAt),
            'admin' => new AdminUser($fullName, $email, $passwordHash, $sellerStatus, $id, $createdAt),
            default => throw new InvalidArgumentException("Unsupported user role: {$role}"),
        };
    }
}
