<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidProductPriceException extends DomainException
{
    public function __construct(public readonly string $price)
    {
        parent::__construct(
            errorMessage: 'A product price must be a non-negative amount with at most two decimal places and must not exceed 999999.99.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::INVALID_PRODUCT_PRICE->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['price' => $this->price];
    }
}
