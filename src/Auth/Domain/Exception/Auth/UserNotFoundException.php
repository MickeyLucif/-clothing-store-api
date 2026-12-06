<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Shared\Domain\Exception\NotFoundException;
use Override;

final class UserNotFoundException extends NotFoundException
{
    public function __construct(public readonly int $userId)
    {
        parent::__construct(
            errorMessage: 'User for email verification not found',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::EMAIL_VERIFICATION_USER_NOT_FOUND->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['user_id' => $this->userId];
    }
}
