<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Mapper;

use Clothing\Auth\Domain\Entity\User;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentUser;

final class UserMapper
{
    public function toDomain(EloquentUser $model): User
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

        return User::reconstitute(
            id: (int) $model->getKey(),
            name: $model->name,
            email: $model->email,
            password: $model->password,
            emailVerified: $model->hasVerifiedEmail(),
            roles: $roles->map(fn (EloquentRole $role): string => $role->name)->all(),
            permissions: $permissions,
        );
    }

    public function toModel(User $user): EloquentUser
    {
        $model = $user->id() !== null
            ? EloquentUser::query()->findOrFail($user->id())
            : new EloquentUser();

        $model->name = $user->name();
        $model->email = $user->email();
        $model->password = $user->password();

        return $model;
    }
}
