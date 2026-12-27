<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidManagerNameException extends DomainException
{
    public function __construct(public readonly string $name)
    {
        parent::__construct(
            errorMessage: 'A manager name must not be empty and must not exceed 255 characters.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ManagerErrorCode::INVALID_MANAGER_NAME->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['name' => $this->name];
    }
}
