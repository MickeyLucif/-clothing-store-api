<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class InvalidCredentialsException extends DomainException
{
    public function __construct(public readonly Guard $guard)
    {
        parent::__construct(
            errorMessage: 'These credentials do not match our records.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::INVALID_CREDENTIALS->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['guard' => $this->guard->value];
    }
}
