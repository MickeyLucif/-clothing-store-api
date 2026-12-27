<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Role;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

/**
 * Nobody changes a role they hold, so an admin cannot widen their own access
 * or lock themselves out by trimming it.
 */
final class OwnRoleModificationException extends DomainException
{
    public function __construct()
    {
        parent::__construct(
            errorMessage: 'You cannot change a role you hold.',
            statusCode: 403,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return RoleErrorCode::OWN_ROLE_MODIFICATION->value;
    }
}
