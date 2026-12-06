<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Mapper;

use Clothing\Auth\Domain\Entity\Permission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;

final class PermissionMapper
{
    public function toDomain(EloquentPermission $model): Permission
    {
        return Permission::reconstitute(
            id: (int) $model->getKey(),
            name: $model->name,
            description: $model->description,
        );
    }

    public function toModel(Permission $permission): EloquentPermission
    {
        $model = $permission->id() !== null
            ? EloquentPermission::query()->findOrFail($permission->id())
            : new EloquentPermission();

        $model->name = $permission->name();
        $model->description = $permission->description();

        return $model;
    }
}
