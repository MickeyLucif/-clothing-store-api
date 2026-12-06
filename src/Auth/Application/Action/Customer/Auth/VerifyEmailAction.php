<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Customer\Auth;

use Clothing\Auth\Application\Input\Customer\Auth\VerifyEmailDataDto;
use Clothing\Auth\Application\Port\UserEventDispatcherInterface;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Domain\Exception\Auth\EmailVerificationFailedException;
use Clothing\Auth\Domain\Exception\Auth\InvalidEmailVerificationException;
use Clothing\Auth\Domain\Exception\Auth\UserNotFoundException;

final readonly class VerifyEmailAction
{
    public function __construct(
        private UserRepositoryInterface $users,
        private UserEventDispatcherInterface $userEvents,
    ) {
    }

    /**
     * @throws EmailVerificationFailedException
     * @throws InvalidEmailVerificationException
     * @throws UserNotFoundException
     */
    public function __invoke(VerifyEmailDataDto $context): bool
    {
        $userId = $context->userId;

        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new UserNotFoundException($userId);
        }

        if (! hash_equals(sha1($user->email()), $context->hash)) {
            throw new InvalidEmailVerificationException($userId);
        }

        if ($user->isEmailVerified()) {
            return false;
        }

        if (! $this->users->markEmailAsVerified($user)) {
            throw new EmailVerificationFailedException($userId);
        }

        $this->userEvents->verified($user);

        return true;
    }
}
