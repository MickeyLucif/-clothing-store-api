<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Resource\Admin;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Infrastructure\Service\PermissionService;

final class AdminResource
{
    /**
     * @param array<int, string> $roles
     * @param array<string, array<int, string>> $permissions
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly array $roles,
        public readonly array $permissions,
    ) {
    }

    public static function make(Admin $admin, PermissionService $service): self
    {
        return new self(
            id: (int) $admin->id(),
            name: $admin->name(),
            email: $admin->email(),
            roles: $admin->roles(),
            permissions: $service->mapper($admin->permissions()),
        );
    }
}
