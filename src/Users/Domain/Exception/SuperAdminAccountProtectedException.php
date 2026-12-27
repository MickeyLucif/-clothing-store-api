<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

/**
 * Only a super admin may grant the Super Admin role or change and delete
 * super admin accounts.
 */
final class SuperAdminAccountProtectedException extends DomainException
{
    public function __construct()
    {
        parent::__construct(
            errorMessage: 'Only a super admin can manage super admin accounts.',
            statusCode: 403,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ManagerErrorCode::SUPER_ADMIN_ACCOUNT_PROTECTED->value;
    }
}
