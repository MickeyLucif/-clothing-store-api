<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidProductStockException extends DomainException
{
    public function __construct(public readonly int $stock)
    {
        parent::__construct(
            errorMessage: 'A product stock must not be negative.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::INVALID_PRODUCT_STOCK->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['stock' => $this->stock];
    }
}
