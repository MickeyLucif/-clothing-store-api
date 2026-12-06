<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Auth;

use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Domain\Contracts\AdminRepositoryInterface;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\UnauthenticatedException;

final readonly class GetAuthenticatedAccountAction
{
    private const GUARD = Guard::ADMIN;

    public function __construct(
        private AuthServiceInterface $authService,
        private AdminRepositoryInterface $admins,
    ) {
    }

    /**
     * @throws UnauthenticatedException
     */
    public function __invoke(): Admin
    {
        $authenticatable = $this->authService->user(self::GUARD);

        $admin = $authenticatable !== null
            ? $this->admins->findById((int) $authenticatable->getAuthIdentifier())
            : null;

        if ($admin === null) {
            throw new UnauthenticatedException(self::GUARD);
        }

        return $admin;
    }
}
