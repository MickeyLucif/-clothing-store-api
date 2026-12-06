<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Port;

use Clothing\Auth\Domain\Entity\User;

interface UserEventDispatcherInterface
{
    public function registered(User $user): void;

    public function verified(User $user): void;
}
