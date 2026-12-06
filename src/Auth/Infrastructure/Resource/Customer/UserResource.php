<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Resource\Customer;

use Clothing\Auth\Domain\Entity\User;

final class UserResource
{
    /** @param array<int, string> $roles */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly bool $emailVerified,
        public readonly array $roles,
    ) {
    }

    public static function make(User $user): self
    {
        return new self(
            id: (int) $user->id(),
            name: $user->name(),
            email: $user->email(),
            emailVerified: $user->isEmailVerified(),
            roles: $user->roles(),
        );
    }
}
