<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidProductSlugException extends DomainException
{
    public function __construct(public readonly string $slug)
    {
        parent::__construct(
            errorMessage: 'A product slug must be a non-empty kebab-case string of lowercase latin letters and digits.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::INVALID_PRODUCT_SLUG->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['slug' => $this->slug];
    }
}
