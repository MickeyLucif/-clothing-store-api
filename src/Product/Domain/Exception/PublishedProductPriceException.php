<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class PublishedProductPriceException extends DomainException
{
    public function __construct(public readonly string $slug)
    {
        parent::__construct(
            errorMessage: 'A published product must have a positive price.',
            statusCode: 409,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::PUBLISHED_PRODUCT_PRICE_REQUIRED->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['slug' => $this->slug];
    }
}
