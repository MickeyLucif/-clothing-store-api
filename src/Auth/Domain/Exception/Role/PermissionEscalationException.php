<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Role;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

/**
 * Only a super admin may grant a permission they do not hold themselves.
 */
final class PermissionEscalationException extends DomainException
{
    /**
     * @param  array<int, string>  $permissions
     */
    public function __construct(public readonly array $permissions)
    {
        parent::__construct(
            errorMessage: 'You cannot grant permissions you do not have.',
            statusCode: 403,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return RoleErrorCode::PERMISSION_ESCALATION->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['permissions' => $this->permissions];
    }
}
