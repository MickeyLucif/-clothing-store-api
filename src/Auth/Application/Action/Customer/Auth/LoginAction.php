<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Customer\Auth;

use Clothing\Auth\Application\Input\Customer\Auth\LoginDataDto;
use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Application\Port\IssuedToken;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Clothing\Auth\Domain\Exception\Auth\EmailNotVerifiedException;
use Clothing\Auth\Domain\Exception\Auth\InvalidCredentialsException;

final readonly class LoginAction
{
    private const GUARD = Guard::API;

    public function __construct(
        private AuthServiceInterface $authService,
        private UserRepositoryInterface $users,
    ) {
    }

    /**
     * The email-verification rule is checked before a token is issued, so
     * an unverified customer never receives a working token.
     *
     * @throws AuthenticatedAccountUnavailableException
     * @throws EmailNotVerifiedException
     * @throws InvalidCredentialsException
     */
    public function __invoke(LoginDataDto $context): IssuedToken
    {
        $userId = $this->authService->validateCredentials(self::GUARD, $context->credentials());

        if ($userId === null) {
            throw new InvalidCredentialsException(self::GUARD);
        }

        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new AuthenticatedAccountUnavailableException(self::GUARD);
        }

        if (! $user->isEmailVerified()) {
            throw new EmailNotVerifiedException($userId);
        }

        return $this->authService->issueToken(self::GUARD, $userId);
    }
}
