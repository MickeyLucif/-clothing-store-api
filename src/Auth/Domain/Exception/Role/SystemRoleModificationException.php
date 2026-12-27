<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Role;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class SystemRoleModificationException extends DomainException
{
    public function __construct()
    {
        parent::__construct(
            errorMessage: 'System roles cannot be renamed, re-guarded or deleted, and only a super admin can change their permissions.',
            statusCode: 403,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return RoleErrorCode::SYSTEM_ROLE_MODIFICATION->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return [];
    }
}
