<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Repository;

use Clothing\Auth\Domain\Contracts\AdminRepositoryInterface;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Infrastructure\Persistense\Mapper\AdminMapper;
use Clothing\Auth\Infrastructure\Persistense\Mapper\RoleMapper;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;

final class AdminRepository implements AdminRepositoryInterface
{
    public function __construct(
        private readonly AdminMapper $mapper,
        private readonly RoleMapper $roleMapper,
    ) {
    }

    public function save(Admin $admin): Admin
    {
        $model = $this->mapper->toModel($admin);
        $model->save();

        return $this->mapper->toDomain($model);
    }

    public function findById(int $id): ?Admin
    {
        $model = EloquentAdmin::query()->find($id);

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function assignRole(Admin $admin, Role $role): Admin
    {
        $model = $this->mapper->toModel($admin);
        $model->assignRole($this->roleMapper->toModel($role));

        return $this->mapper->toDomain($model);
    }
}
