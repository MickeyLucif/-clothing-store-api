<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidEmailVerificationException extends DomainException
{
    public function __construct(public readonly int $userId)
    {
        parent::__construct(
            errorMessage: 'Invalid email verification link',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::INVALID_EMAIL_VERIFICATION_LINK->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['user_id' => $this->userId];
    }
}
