<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Auth;

use Clothing\Auth\Application\Input\Admin\Auth\LoginDataDto;
use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Application\Port\IssuedToken;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Clothing\Auth\Domain\Exception\Auth\InvalidCredentialsException;

final readonly class LoginAction
{
    private const GUARD = Guard::ADMIN;

    public function __construct(
        private AuthServiceInterface $authService,
    ) {
    }

    /**
     * @throws AuthenticatedAccountUnavailableException
     * @throws InvalidCredentialsException
     */
    public function __invoke(LoginDataDto $context): IssuedToken
    {
        $adminId = $this->authService->validateCredentials(self::GUARD, $context->credentials());

        if ($adminId === null) {
            throw new InvalidCredentialsException(self::GUARD);
        }

        return $this->authService->issueToken(self::GUARD, $adminId);
    }
}
