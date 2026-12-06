<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\NotFoundException;
use Override;

final class ProductNotFoundException extends NotFoundException
{
    public function __construct(public readonly string $slug)
    {
        parent::__construct('Product not found.');
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::PRODUCT_NOT_FOUND->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['slug' => $this->slug];
    }
}
