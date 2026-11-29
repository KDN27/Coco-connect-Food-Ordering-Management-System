<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Core\AuthException;
use CocoConnect\Core\SessionManager;
use CocoConnect\Models\AbstractUser;
use CocoConnect\Models\CustomerUser;
use CocoConnect\Repositories\UserRepository;
use PDOException;

/**
 * Application service encapsulating authentication, registration, and role-based access control.
 */
final class AuthService
{
    private SessionManager $session;

    private UserRepository $users;

    public function __construct(SessionManager $session, UserRepository $users)
    {
        $this->session = $session;
        $this->users = $users;
    }

    public function isLoggedIn(): bool
    {
        return $this->session->isLoggedIn();
    }

    public function getCurrentUser(): ?AbstractUser
    {
        $userId = $this->session->getSessionUserId();
        if ($userId === null) {
            return null;
        }

        $user = $this->users->findUserWithSellerStatusById($userId);
        if ($user === null) {
            $this->session->clearSessionUser();
            return null;
        }

        $this->session->setSessionUser(
            (int) $user->getId(),
            $user->getFullName(),
            $user->getEmail(),
            $user->getRoleName()
        );

        return $user;
    }

    /**
     * @param array<int, string>|string $roles
     */
    public function hasRole(array|string $roles): bool
    {
        $user = $this->getCurrentUser();
        if ($user === null) {
            return false;
        }

        $allowedRoles = is_array($roles) ? $roles : [$roles];

        return $user->canAccessAnyRole($allowedRoles);
    }

    /**
     * @param array<int, string>|string $roles
     */
    public function requireRole(array|string $roles): AbstractUser
    {
        $user = $this->getCurrentUser();

        if ($user === null) {
            http_response_code(401);
            exit('Authentication required.');
        }

        $allowedRoles = is_array($roles) ? $roles : [$roles];

        if (!$user->canAccessAnyRole($allowedRoles)) {
            http_response_code(403);
            exit('Forbidden.');
        }

        return $user;
    }

    public function logout(): void
    {
        $this->session->clearSessionUser();
        $this->session->regenerateCsrfToken();
    }

    public function register(string $rawName, string $rawEmail, string $password): CustomerUser
    {
        $email = $this->validateEmail($rawEmail, 'register');
        $this->validatePasswordBounds($password, 'register', $email);

        $name = trim($rawName);
        $name = preg_replace('/\s+/u', ' ', $name) ?? '';

        if (preg_match('/\A[\s\S]{2,100}\z/u', $name) !== 1) {
            throw new AuthException('Enter a name between 2 and 100 characters.', 'register', $email);
        }

        if (mb_strlen($password, 'UTF-8') < 8) {
            throw new AuthException('Choose a password with at least 8 characters.', 'register', $email);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $userId = $this->users->createCustomer($name, $email, $passwordHash);
        } catch (PDOException $exception) {
            if (
                $exception->getCode() === '23000' &&
                (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw new AuthException(
                    'An account with that email already exists. Please sign in instead.',
                    'register',
                    $email
                );
            }
            throw $exception;
        }

        $this->session->regenerateId(true);
        $this->session->setSessionUser($userId, $name, $email, 'customer');

        return new CustomerUser($name, $email, $passwordHash, null, $userId);
    }

    public function login(string $rawEmail, string $password): AbstractUser
    {
        $email = $this->validateEmail($rawEmail, 'login');
        $this->validatePasswordBounds($password, 'login', $email);

        $row = $this->users->findAuthRowByEmail($email);

        if ($row === null || !password_verify($password, (string) $row['password_hash'])) {
            throw new AuthException('Email or password is incorrect.', 'login', $email);
        }

        if (password_needs_rehash((string) $row['password_hash'], PASSWORD_DEFAULT)) {
            $this->users->updatePasswordHash(
                (int) $row['id'],
                password_hash($password, PASSWORD_DEFAULT)
            );
        }

        $this->session->regenerateId(true);
        $this->session->setSessionUser(
            (int) $row['id'],
            (string) $row['full_name'],
            (string) $row['email'],
            (string) $row['role']
        );

        return $this->users->findUserWithSellerStatusById((int) $row['id'])
            ?? new CustomerUser((string) $row['full_name'], (string) $row['email'], '', null, (int) $row['id']);
    }

    private function validateEmail(string $rawEmail, string $mode): string
    {
        $email = strtolower(trim($rawEmail));

        if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new AuthException('Enter a valid email address.', $mode, $email);
        }

        return $email;
    }

    private function validatePasswordBounds(string $password, string $mode, string $email): void
    {
        if ($password === '' || strlen($password) > 72) {
            throw new AuthException('Enter a password of 1 to 72 bytes.', $mode, $email);
        }
    }
}
