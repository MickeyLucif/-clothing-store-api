<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Exception;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class ManagerEmailAlreadyTakenException extends DomainException
{
    public function __construct()
    {
        parent::__construct(
            errorMessage: 'An account with this email already exists.',
            statusCode: 409,
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ManagerErrorCode::MANAGER_EMAIL_ALREADY_TAKEN->value;
    }
}
