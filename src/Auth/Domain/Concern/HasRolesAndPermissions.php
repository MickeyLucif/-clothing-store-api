<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Concern;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use InvalidArgumentException;

trait HasRolesAndPermissions
{
    abstract public function authorizationGuard(): Guard;

    /** @return MorphToMany<EloquentRole, $this> */
    public function roles(): MorphToMany
    {
        return $this->morphToMany(
            EloquentRole::class,
            'model',
            'model_has_roles',
            'model_id',
            'role_id',
        );
    }

    /** @return MorphToMany<EloquentPermission, $this> */
    public function permissions(): MorphToMany
    {
        return $this->morphToMany(
            EloquentPermission::class,
            'model',
            'model_has_permissions',
            'model_id',
            'permission_id',
        );
    }

    public function assignRole(EloquentRole $role): static
    {
        $this->ensureGuardMatches($role->guard_name);
        $this->roles()->syncWithoutDetaching([$role->getKey()]);
        $this->unsetRelation('roles');

        return $this;
    }

    public function givePermissionTo(EloquentPermission $permission): static
    {
        $this->permissions()->syncWithoutDetaching([$permission->getKey()]);
        $this->unsetRelation('permissions');

        return $this;
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles()
            ->where('name', $roleName)
            ->where('guard_name', $this->authorizationGuard()->value)
            ->exists();
    }

    public function hasPermissionTo(string $permissionName): bool
    {
        $guardName = $this->authorizationGuard()->value;

        $hasDirectPermission = $this->permissions()
            ->where('name', $permissionName)
            ->exists();

        if ($hasDirectPermission) {
            return true;
        }

        return $this->roles()
            ->where('guard_name', $guardName)
            ->whereHas('permissions', static function ($query) use ($permissionName): void {
                $query->where('permissions.name', $permissionName);
            })
            ->exists();
    }

    private function ensureGuardMatches(string $guardName): void
    {
        if ($guardName !== $this->authorizationGuard()->value) {
            throw new InvalidArgumentException('Role guard does not match the model guard.');
        }
    }
}
