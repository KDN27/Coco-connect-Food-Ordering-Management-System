<?php

declare(strict_types=1);

namespace CocoConnect\Core;

/**
 * Encapsulates PHP session lifecycle, CSRF tokens, flash messages, and user state.
 */
final class SessionManager
{
    private static ?self $instance = null;

    private bool $started = false;

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function start(): void
    {
        if ($this->started || session_status() === PHP_SESSION_ACTIVE) {
            $this->ensureCsrfToken();
            $this->started = true;
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
        $this->ensureCsrfToken();
        $this->started = true;
    }

    public function getCsrfToken(): string
    {
        $this->ensureCsrfToken();

        return (string) $_SESSION['csrf_token'];
    }

    public function verifyCsrfToken(string $providedToken): bool
    {
        return isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $providedToken);
    }

    public function regenerateCsrfToken(): void
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public function regenerateId(bool $deleteOldSession = true): void
    {
        session_regenerate_id($deleteOldSession);
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user'])
            && is_array($_SESSION['user'])
            && isset($_SESSION['user']['id'])
            && is_int($_SESSION['user']['id'])
            && $_SESSION['user']['id'] > 0;
    }

    public function getSessionUserId(): ?int
    {
        return $this->isLoggedIn() ? $_SESSION['user']['id'] : null;
    }

    public function setSessionUser(int $id, string $name, string $email, string $role): void
    {
        $_SESSION['user'] = [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'role' => $role,
        ];
    }

    public function clearSessionUser(): void
    {
        unset($_SESSION['user']);
        $this->regenerateId(true);
    }

    public function setAuthFlash(string $message, string $mode, string $type = 'error', string $email = ''): void
    {
        $_SESSION['auth_flash'] = [
            'message' => $message,
            'mode' => $mode,
            'type' => $type,
            'email' => $email,
        ];
    }

    /**
     * @return array{message: string, mode: string, type: string, email: string}|null
     */
    public function consumeAuthFlash(): ?array
    {
        $flash = $_SESSION['auth_flash'] ?? null;
        unset($_SESSION['auth_flash']);

        if (!is_array($flash)) {
            return null;
        }

        return [
            'message' => isset($flash['message']) && is_string($flash['message']) ? $flash['message'] : '',
            'mode' => ($flash['mode'] ?? '') === 'register' ? 'register' : 'login',
            'type' => ($flash['type'] ?? '') === 'error' ? 'error' : 'success',
            'email' => isset($flash['email']) && is_string($flash['email']) ? $flash['email'] : '',
        ];
    }

    public function setMarketplaceFlash(string $message, string $type = 'success'): void
    {
        $_SESSION['marketplace_flash'] = [
            'message' => $message,
            'type' => $type,
        ];
    }

    /**
     * @return array{message: string, type: string}|null
     */
    public function consumeMarketplaceFlash(): ?array
    {
        $flash = $_SESSION['marketplace_flash'] ?? null;
        unset($_SESSION['marketplace_flash']);

        return is_array($flash) ? $flash : null;
    }

    private function ensureCsrfToken(): void
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }
}
