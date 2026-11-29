<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Models\AbstractUser;
use CocoConnect\Models\UserFactory;

/**
 * Persistence repository for user accounts and role elevation.
 */
final class UserRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'users';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return UserFactory::fromDatabaseRow($row);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findAuthRowByEmail(string $email): ?array
    {
        return $this->fetchOne(
            'SELECT id, full_name, email, password_hash, role FROM users WHERE email = :email LIMIT 1',
            ['email' => $email]
        );
    }

    public function findUserWithSellerStatusById(int $userId): ?AbstractUser
    {
        $row = $this->fetchOne(
            'SELECT users.id, users.full_name AS name, users.email, users.role, sellers.status AS seller_status
             FROM users
             LEFT JOIN sellers ON sellers.user_id = users.id
             WHERE users.id = :id
             LIMIT 1',
            ['id' => $userId]
        );

        return $row !== null ? UserFactory::fromDatabaseRow($row) : null;
    }

    public function createCustomer(string $fullName, string $email, string $passwordHash): int
    {
        $this->executeStatement(
            "INSERT INTO users (full_name, email, password_hash, role)
             VALUES (:full_name, :email, :password_hash, 'customer')",
            [
                'full_name' => $fullName,
                'email' => $email,
                'password_hash' => $passwordHash,
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePasswordHash(int $userId, string $passwordHash): void
    {
        $this->executeStatement(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id',
            [
                'password_hash' => $passwordHash,
                'id' => $userId,
            ]
        );
    }

    public function promoteCustomerToSeller(int $userId): bool
    {
        return $this->executeStatement(
            "UPDATE users SET role = 'seller' WHERE id = :user_id AND role = 'customer'",
            ['user_id' => $userId]
        ) === 1;
    }

    public function countCustomers(): int
    {
        return (int) $this->fetchScalar("SELECT COUNT(*) FROM users WHERE role = 'customer'");
    }
}
