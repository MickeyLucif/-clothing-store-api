<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Repository;

use Clothing\Auth\Domain\Contracts\PermissionRepositoryInterface;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Permission;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Persistense\Mapper\RoleMapper;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;

final class RoleRepository implements RoleRepositoryInterface
{
    public function __construct(
        private readonly RoleMapper $mapper,
        private readonly PermissionRepositoryInterface $permissions,
    ) {
    }

    public function save(Role $role): Role
    {
        $model = $this->mapper->toModel($role);
        $model->save();

        $permissionIds = array_map(
            fn (Permission $permission): ?int => $permission->id(),
            $this->permissions->findManyByNames($role->permissions()),
        );
        $model->permissions()->sync($permissionIds);

        return $this->mapper->toDomain($model);
    }

    public function findByName(string $name): ?Role
    {
        $model = EloquentRole::query()
            ->where('name', trim($name))
            ->first();

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function findBySlug(string $slug): ?Role
    {
        $model = EloquentRole::query()
            ->where('slug', trim($slug))
            ->first();

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function findOrCreate(string $name, Guard $guard, bool $isSystem = false): Role
    {
        return $this->findByName($name)
            ?? $this->save(Role::create($name, $guard, $isSystem));
    }

    public function createOrUpdate(Role $role): Role
    {
        $existing = $this->findByName($role->name());

        if ($existing === null) {
            return $this->save($role);
        }

        return $this->save($existing);
    }

    public function allForGuard(?Guard $guard, ?string $search = null, ?Admin $user = null): array
    {
        // Only a super admin and an admin manage roles
        if ($user !== null && !$user->isSuperAdmin() && !$user->isAdmin()) {
            return [];
        }

        $query = EloquentRole::query()
            ->with('permissions')
            ->withCount('permissions')
            ->orderBy('name');

        if ($guard !== null) {
            $query->where('guard_name', $guard->value);
        }

        if ($search !== null && $search !== '') {
            $query->where('name', 'ILIKE', "%{$search}%");
        }

        // An admin sees every role except Super Admin; a super admin sees all
        if ($user !== null && !$user->isSuperAdmin()) {
            $query->where('name', '!=', DefaultAdminRoleName::SUPER_ADMIN->value);
        }

        return $query->get()
            ->map(fn (EloquentRole $model): Role => $this->mapper->toDomain($model))
            ->all();
    }

    public function delete(Role $role): void
    {
        $role->guardAgainstSystemRole();

        $id = $role->id();

        if ($id === null) {
            return;
        }

        EloquentRole::destroy($id);
    }
}
