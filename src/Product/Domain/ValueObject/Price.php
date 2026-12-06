<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\ValueObject;

use Clothing\Product\Domain\Exception\InvalidProductPriceException;

/**
 * Immutable money amount stored in minor units (cents) so arithmetic and
 * comparisons never go through floats. The upper bound mirrors the
 * `decimal(8, 2)` column the price is persisted in.
 */
final readonly class Price
{
    public const int MAX_CENTS = 99_999_999;

    private function __construct(
        private int $cents,
    ) {
    }

    public static function fromCents(int $cents): self
    {
        if ($cents < 0 || $cents > self::MAX_CENTS) {
            throw new InvalidProductPriceException((string) $cents);
        }

        return new self($cents);
    }

    /**
     * Accepts a non-negative decimal string with at most two fraction
     * digits, e.g. "1299", "12.5" or "12.50".
     */
    public static function fromDecimal(string $amount): self
    {
        $amount = trim($amount);

        if (preg_match('/^(\d+)(?:\.(\d{1,2}))?$/', $amount, $matches) !== 1) {
            throw new InvalidProductPriceException($amount);
        }

        $units = ltrim($matches[1], '0');
        $fraction = str_pad($matches[2] ?? '', 2, '0');

        if (strlen($units) > strlen((string) intdiv(self::MAX_CENTS, 100))) {
            throw new InvalidProductPriceException($amount);
        }

        return self::fromCents((int) $units * 100 + (int) $fraction);
    }

    public function cents(): int
    {
        return $this->cents;
    }

    public function toDecimal(): string
    {
        return sprintf('%d.%02d', intdiv($this->cents, 100), $this->cents % 100);
    }

    public function isZero(): bool
    {
        return $this->cents === 0;
    }

    public function equals(self $other): bool
    {
        return $this->cents === $other->cents;
    }
}
