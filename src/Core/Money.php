<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use InvalidArgumentException;

/**
 * Immutable Value Object representing monetary amounts using integer cents
 * to prevent floating-point rounding discrepancies.
 */
final class Money
{
    private int $cents;

    private function __construct(int $cents)
    {
        if ($cents < 0) {
            throw new InvalidArgumentException('Monetary amount cannot be negative.');
        }
        $this->cents = $cents;
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public static function fromCents(int $cents): self
    {
        return new self($cents);
    }

    public static function fromDecimal(string $amount): self
    {
        if (preg_match('/\A(\d+)(?:\.(\d{1,2}))?\z/', $amount, $matches) !== 1) {
            throw new InvalidArgumentException('Invalid monetary amount.');
        }

        $fraction = str_pad($matches[2] ?? '', 2, '0');

        return new self(((int) $matches[1] * 100) + (int) $fraction);
    }

    public function getCents(): int
    {
        return $this->cents;
    }

    public function add(self $other): self
    {
        return new self($this->cents + $other->cents);
    }

    public function multiply(int $quantity): self
    {
        if ($quantity < 0) {
            throw new InvalidArgumentException('Multiplier cannot be negative.');
        }

        return new self($this->cents * $quantity);
    }

    public function toDecimal(): string
    {
        return intdiv($this->cents, 100) . '.' . str_pad((string) ($this->cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public function format(): string
    {
        return number_format((float) $this->toDecimal(), 2, '.', ',');
    }
}
