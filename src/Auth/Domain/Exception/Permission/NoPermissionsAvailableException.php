<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Permission;

use Clothing\Shared\Domain\Exception\DomainException;

final class NoPermissionsAvailableException extends DomainException
{
    public function __construct(public readonly string $guardName)
    {
        parent::__construct(
            errorMessage: "No permissions are registered for the {$guardName} guard. "
                .'Run roles:sync-permissions before granting them.',
        );
    }

    public function getDomainErrorCode(): string
    {
        return PermissionErrorCode::NO_PERMISSIONS_AVAILABLE_FOR_GUARD->value;
    }
}
