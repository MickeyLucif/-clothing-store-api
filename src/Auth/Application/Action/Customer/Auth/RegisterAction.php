<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Customer\Auth;

use Clothing\Auth\Application\Input\Customer\Auth\RegisterDataDto;
use Clothing\Auth\Application\Port\TransactionManagerInterface;
use Clothing\Auth\Application\Port\UserEventDispatcherInterface;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Domain\Entity\User;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Enum\Role as RoleEnum;
use Throwable;

final readonly class RegisterAction
{
    private const GUARD = Guard::API;

    public function __construct(
        private UserRepositoryInterface $users,
        private RoleRepositoryInterface $roles,
        private TransactionManagerInterface $transactions,
        private UserEventDispatcherInterface $userEvents,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function __invoke(RegisterDataDto $context): User
    {
        $user = $this->transactions->run(function () use ($context): User {
            $user = $this->users->save(User::create($context->name, $context->email, $context->password));
            $role = $this->roles->findOrCreate(RoleEnum::CUSTOMER->value, self::GUARD);

            return $this->users->assignRole($user, $role);
        });

        $this->userEvents->registered($user);

        return $user;
    }
}
