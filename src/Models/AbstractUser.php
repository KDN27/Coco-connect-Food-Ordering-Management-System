<?php

declare(strict_types=1);

namespace CocoConnect\Models;

use CocoConnect\Contracts\NavigableRoleInterface;
use CocoConnect\Core\BaseEntity;
use InvalidArgumentException;

/**
 * Abstract base user representing any authenticated account in CocoConnect.
 *
 * OOP Pillars:
 * - Abstraction: declares role-specific contracts via NavigableRoleInterface.
 * - Inheritance: shares identity, name, email, password verification, and
 *   authorization logic across CustomerUser, SellerUser, and AdminUser.
 * - Encapsulation: keeps sensitive fields (passwordHash) private/protected
 *   with validated setters and password verification methods.
 */
abstract class AbstractUser extends BaseEntity implements NavigableRoleInterface
{
    protected string $fullName;

    protected string $email;

    protected string $passwordHash;

    protected ?string $sellerStatus;

    public function __construct(
        string $fullName,
        string $email,
        string $passwordHash = '',
        ?string $sellerStatus = null,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($id, $createdAt);
        $this->fullName = $fullName;
        $this->email = strtolower(trim($email));
        $this->passwordHash = $passwordHash;
        $this->sellerStatus = $sellerStatus;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getSellerStatus(): ?string
    {
        return $this->sellerStatus;
    }

    public function verifyPassword(string $plainPassword): bool
    {
        return $this->passwordHash !== '' && password_verify($plainPassword, $this->passwordHash);
    }

    public function needsPasswordRehash(): bool
    {
        return $this->passwordHash !== '' && password_needs_rehash($this->passwordHash, PASSWORD_DEFAULT);
    }

    public function canAccessRole(string $requiredRole): bool
    {
        return $this->getRoleName() === $requiredRole;
    }

    /**
     * Evaluates role membership polymorphically against each role's access rules.
     *
     * @param string[] $allowedRoles
     */
    public function canAccessAnyRole(array $allowedRoles): bool
    {
        foreach ($allowedRoles as $role) {
            if ($this->canAccessRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function validate(): void
    {
        if (strlen($this->email) > 254 || filter_var($this->email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Enter a valid email address.');
        }

        if (preg_match('/\A[\s\S]{2,100}\z/u', $this->fullName) !== 1) {
            throw new InvalidArgumentException('Enter a name between 2 and 100 characters.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->fullName,
            'email' => $this->email,
            'role' => $this->getRoleName(),
            'seller_status' => $this->sellerStatus,
        ];
    }
}
