<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

/**
 * An admin may not change their own role or delete their own account,
 * so nobody locks themselves out of the admin panel.
 */
final class OwnAccountModificationException extends DomainException
{
    public function __construct()
    {
        parent::__construct(
            errorMessage: 'You cannot change your own role or delete your own account.',
            statusCode: 403,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ManagerErrorCode::OWN_ACCOUNT_MODIFICATION->value;
    }
}
