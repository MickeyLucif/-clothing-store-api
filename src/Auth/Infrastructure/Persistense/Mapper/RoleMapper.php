<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Mapper;

use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;

final class RoleMapper
{
    public function toDomain(EloquentRole $model): Role
    {
        $permissions = $model->relationLoaded('permissions')
            ? $model->permissions
            : $model->permissions()->get();

        return Role::reconstitute(
            id: (int) $model->getKey(),
            name: $model->name,
            slug: (string) $model->slug,
            guard: Guard::from($model->guard_name),
            permissions: $permissions->map(fn (EloquentPermission $permission): string => $permission->name)->all(),
            isSystem: (bool) $model->is_system,
        );
    }

    public function toModel(Role $role): EloquentRole
    {
        $model = $role->id() !== null
            ? EloquentRole::query()->findOrFail($role->id())
            : new EloquentRole();

        $model->name = $role->name();
        $model->slug = $role->slug();
        $model->guard_name = $role->guard()->value;
        $model->is_system = $role->isSystem();

        return $model;
    }
}
