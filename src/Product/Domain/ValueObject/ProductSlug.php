<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\ValueObject;

use Clothing\Product\Domain\Exception\InvalidProductSlugException;

final readonly class ProductSlug
{
    private const int MAX_LENGTH = 255;

    private function __construct(
        private string $value,
    ) {
    }

    public static function fromString(string $value): self
    {
        $value = trim($value);

        if (
            $value === ''
            || mb_strlen($value) > self::MAX_LENGTH
            || preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value) !== 1
        ) {
            throw new InvalidProductSlugException($value);
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
