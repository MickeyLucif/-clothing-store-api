<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Mapper;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;

final class AdminMapper
{
    public function toDomain(EloquentAdmin $model): Admin
    {
        $roles = $model->relationLoaded('roles')
            ? $model->roles
            : $model->roles()->with('permissions')->get();

        $directPermissions = $model->relationLoaded('permissions')
            ? $model->permissions
            : $model->permissions()->get();

        $permissions = $directPermissions
            ->toBase()
            ->map(fn (EloquentPermission $permission): string => $permission->name)
            ->merge($roles->toBase()->flatMap(
                fn (EloquentRole $role) => $role->permissions->map(
                    fn (EloquentPermission $permission): string => $permission->name,
                ),
            ))
            ->unique()
            ->values()
            ->all();

        return Admin::reconstitute(
            id: (int) $model->getKey(),
            name: $model->name,
            email: $model->email,
            password: $model->password,
            roles: $roles->map(fn (EloquentRole $role): string => $role->name)->all(),
            permissions: $permissions,
        );
    }

    public function toModel(Admin $admin): EloquentAdmin
    {
        $model = $admin->id() !== null
            ? EloquentAdmin::query()->findOrFail($admin->id())
            : new EloquentAdmin();

        $model->name = $admin->name();
        $model->email = $admin->email();
        $model->password = $admin->password();

        return $model;
    }
}
