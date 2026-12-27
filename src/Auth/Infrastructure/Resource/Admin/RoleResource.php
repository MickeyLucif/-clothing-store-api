<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Resource\Admin;

use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Infrastructure\Service\PermissionService;

final class RoleResource
{
    /** @param array<string, array<int, string>> $permissions */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $slug,
        public readonly string $guard,
        public readonly bool $isSystem,
        public readonly array $permissions
    ) {
    }

    public static function make(Role $role, PermissionService $permissionService): self
    {
        return new self(
            id: (int) $role->id(),
            name: $role->name(),
            slug: $role->slug(),
            guard: $role->guard()->value,
            isSystem: $role->isSystem(),
            permissions: $permissionService->mapper($role->permissions())
        );
    }

    /**
     * @param  array<int, Role>  $roles
     * @return array<int, self>
     */
    public static function collection(array $roles, PermissionService $permissionService): array
    {
        return array_map(
            fn (Role $role): self => self::make($role, $permissionService),
            $roles,
        );
    }
}
