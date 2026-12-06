<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Port;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Illuminate\Contracts\Auth\Authenticatable;

interface AuthServiceInterface
{
    /**
     * Checks the credentials against the guard's user provider without
     * issuing a token, so the caller can apply its own rules first.
     *
     * @param  array<string, string>  $credentials
     * @return int|null The account identifier, or null when the credentials are wrong.
     */
    public function validateCredentials(Guard $guard, array $credentials): ?int;

    /**
     * @throws AuthenticatedAccountUnavailableException
     */
    public function issueToken(Guard $guard, int $accountId): IssuedToken;

    public function revokeCurrentToken(Guard $guard): void;

    public function user(Guard $guard): ?Authenticatable;
}
