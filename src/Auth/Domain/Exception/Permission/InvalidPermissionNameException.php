<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Permission;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidPermissionNameException extends DomainException
{
    public function __construct(public readonly string $name)
    {
        parent::__construct(
            errorMessage: 'A permission name must not be empty.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return PermissionErrorCode::INVALID_PERMISSION_NAME->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['name' => $this->name];
    }
}
