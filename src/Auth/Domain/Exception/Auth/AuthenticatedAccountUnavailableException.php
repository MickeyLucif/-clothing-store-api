<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class AuthenticatedAccountUnavailableException extends DomainException
{
    public function __construct(public readonly Guard $guard)
    {
        parent::__construct(
            errorMessage: "The {$guard->value} guard issued a token but could not resolve the account.",
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::AUTHENTICATED_ACCOUNT_UNAVAILABLE->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['guard' => $this->guard->value];
    }
}
