<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Customer\Auth;

use Clothing\Auth\Application\Input\Customer\Auth\ResendEmailVerificationDataDto;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;

final readonly class ResendEmailVerificationAction
{
    public function __construct(
        private UserRepositoryInterface $users,
    ) {
    }

    public function __invoke(ResendEmailVerificationDataDto $context): void
    {
        $user = $this->users->findByEmail($context->email);

        if ($user === null || $user->isEmailVerified()) {
            return;
        }

        $this->users->sendEmailVerificationNotification($user);
    }
}
