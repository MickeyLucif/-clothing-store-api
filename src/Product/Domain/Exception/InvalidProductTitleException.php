<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidProductTitleException extends DomainException
{
    public function __construct(public readonly string $title)
    {
        parent::__construct(
            errorMessage: 'A product title must not be empty and must not exceed 255 characters.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ProductErrorCode::INVALID_PRODUCT_TITLE->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['title' => $this->title];
    }
}
