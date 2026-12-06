<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Service;

use Clothing\Auth\Application\Port\UserEventDispatcherInterface;
use Clothing\Auth\Domain\Entity\User;
use Clothing\Auth\Infrastructure\Persistense\Mapper\UserMapper;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Events\Dispatcher;

final readonly class UserEventDispatcher implements UserEventDispatcherInterface
{
    public function __construct(
        private Dispatcher $events,
        private UserMapper $mapper,
    ) {
    }

    public function registered(User $user): void
    {
        $this->events->dispatch(new Registered($this->mapper->toModel($user)));
    }

    public function verified(User $user): void
    {
        $this->events->dispatch(new Verified($this->mapper->toModel($user)));
    }
}
