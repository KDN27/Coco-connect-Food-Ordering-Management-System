<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use RuntimeException;

/**
 * Domain exception thrown during authentication or registration failures,
 * preserving the form mode and prefilled email for user feedback.
 */
final class AuthException extends RuntimeException
{
    private string $mode;

    private string $email;

    public function __construct(string $message, string $mode = 'login', string $email = '')
    {
        parent::__construct($message);
        $this->mode = $mode;
        $this->email = $email;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
