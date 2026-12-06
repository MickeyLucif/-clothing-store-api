<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Auth;

use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Domain\Enum\Guard;

final readonly class LogoutAction
{
    private const GUARD = Guard::ADMIN;

    public function __construct(
        private AuthServiceInterface $authService,
    ) {
    }

    public function __invoke(): void
    {
        $this->authService->revokeCurrentToken(self::GUARD);
    }
}
