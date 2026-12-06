<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Role;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidRoleNameException extends DomainException
{
    public function __construct(public readonly string $name)
    {
        parent::__construct(
            errorMessage: 'A role name must not be empty and must not exceed 255 characters.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return RoleErrorCode::INVALID_ROLE_NAME->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['name' => $this->name];
    }
}
