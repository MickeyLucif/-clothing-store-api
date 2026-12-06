<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class EmailNotVerifiedException extends DomainException
{
    public function __construct(public readonly int $userId)
    {
        parent::__construct(
            errorMessage: 'Email not verified',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::EMAIL_NOT_VERIFIED->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['user_id' => $this->userId];
    }
}
