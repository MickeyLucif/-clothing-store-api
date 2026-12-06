<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Auth;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Shared\Domain\Exception\DomainException;
use Override;

final class UnauthenticatedException extends DomainException
{
    public function __construct(public readonly Guard $guard)
    {
        parent::__construct(
            errorMessage: 'Unauthenticated.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AuthErrorCode::UNAUTHENTICATED->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['guard' => $this->guard->value];
    }
}
