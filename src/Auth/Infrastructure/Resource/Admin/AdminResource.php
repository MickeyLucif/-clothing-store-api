<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Resource\Admin;

use Clothing\Auth\Domain\Entity\Admin;

final class AdminResource
{
    /** @param array<int, string> $roles */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly array $roles,
    ) {
    }

    public static function make(Admin $admin): self
    {
        return new self(
            id: (int) $admin->id(),
            name: $admin->name(),
            email: $admin->email(),
            roles: $admin->roles(),
        );
    }
}
