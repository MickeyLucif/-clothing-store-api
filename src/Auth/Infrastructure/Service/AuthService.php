<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Service;

use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Application\Port\IssuedToken;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\AccessToken;
use Laravel\Passport\Contracts\OAuthenticatable;
use LogicException;

/**
 * Passport-backed authentication: credentials are checked against the
 * guard's user provider and a personal access token is issued through the
 * personal access client registered for that provider.
 */
final class AuthService implements AuthServiceInterface
{
    private const string TOKEN_NAME = 'auth';

    public function validateCredentials(Guard $guard, array $credentials): ?int
    {
        $provider = $this->provider($guard);
        $account = $provider->retrieveByCredentials($credentials);

        if ($account === null || ! $provider->validateCredentials($account, $credentials)) {
            return null;
        }

        return (int) $account->getAuthIdentifier();
    }

    public function issueToken(Guard $guard, int $accountId): IssuedToken
    {
        $account = $this->provider($guard)->retrieveById($accountId);

        if (! $account instanceof OAuthenticatable) {
            throw new AuthenticatedAccountUnavailableException($guard);
        }

        return new IssuedToken(
            accessToken: $account->createToken(self::TOKEN_NAME)->accessToken,
            expiresIn: (int) config('passport.personal_access_token_ttl') * 60,
        );
    }

    public function revokeCurrentToken(Guard $guard): void
    {
        $account = $this->user($guard);
        $token = $account instanceof OAuthenticatable ? $account->currentAccessToken() : null;

        if ($token instanceof AccessToken) {
            $token->revoke();
        }
    }

    public function user(Guard $guard): ?Authenticatable
    {
        return Auth::guard($guard->value)->user();
    }

    private function provider(Guard $guard): UserProvider
    {
        $providerName = config("auth.guards.{$guard->value}.provider");
        $provider = is_string($providerName) ? Auth::createUserProvider($providerName) : null;

        return $provider ?? throw new LogicException("No user provider is configured for the {$guard->value} guard.");
    }
}
