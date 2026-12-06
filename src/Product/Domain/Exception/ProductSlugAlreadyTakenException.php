<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class ProductSlugAlreadyTakenException extends DomainException
{
    public function __construct(public readonly string $slug)
    {
        parent::__construct(
            errorMessage: 'A product with this slug already exists.',
            statusCode: 409,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::PRODUCT_SLUG_ALREADY_TAKEN->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['slug' => $this->slug];
    }
}
