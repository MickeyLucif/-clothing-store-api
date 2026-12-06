<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Customer\Auth;

use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Domain\Entity\User;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\UnauthenticatedException;

final readonly class GetAuthenticatedAccountAction
{
    private const GUARD = Guard::API;

    public function __construct(
        private AuthServiceInterface $authService,
        private UserRepositoryInterface $users,
    ) {
    }

    /**
     * @throws UnauthenticatedException
     */
    public function __invoke(): User
    {
        $authenticatable = $this->authService->user(self::GUARD);

        $user = $authenticatable !== null
            ? $this->users->findById((int) $authenticatable->getAuthIdentifier())
            : null;

        if ($user === null) {
            throw new UnauthenticatedException(self::GUARD);
        }

        return $user;
    }
}
