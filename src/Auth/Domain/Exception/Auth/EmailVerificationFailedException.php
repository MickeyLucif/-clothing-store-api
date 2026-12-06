<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class EmailVerificationFailedException extends DomainException
{
    public function __construct(public readonly int $userId)
    {
        parent::__construct(
            errorMessage: 'Email verification could not be saved. Please try again.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::EMAIL_VERIFICATION_FAILED->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['user_id' => $this->userId];
    }
}
