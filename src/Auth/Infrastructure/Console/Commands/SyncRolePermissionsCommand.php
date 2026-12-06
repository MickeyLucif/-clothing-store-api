<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Console\Commands;

use Clothing\Auth\Domain\Contracts\PermissionRepositoryInterface;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Permission;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Role\RoleNotFoundException;
use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'roles:sync-permissions',
    description: 'Synchronize existing role permissions using the configured enum permission sets'
)
]
class SyncRolePermissionsCommand extends Command
{
    public function handle(PermissionRepositoryInterface $permissionRepository, RoleRepositoryInterface $roleRepository): void
    {
        $permissionsConfig = config('permissions');

        $this->createPermissions($permissionsConfig, $permissionRepository);
        $this->createRoles($roleRepository);
        $this->syncPermissions($permissionsConfig, $roleRepository);
    }

    /** @param array<int, array{name: string, description: string, group: string, roles: array<int, string>}> $permissionsConfig */
    private function createPermissions(
        array $permissionsConfig,
        PermissionRepositoryInterface $permissionRepository
    ): void {
        foreach ($permissionsConfig as $permissionConfig) {
            $permission = Permission::create($permissionConfig['name'], $permissionConfig['description']);

            $permissionRepository->createOrUpdate($permission);
        }
    }

    /** @param array<int, array{name: string, description: string, group: string, roles: array<int, string>}> $permissionsConfig */
    private function syncPermissions(array $permissionsConfig, RoleRepositoryInterface $roleRepository): void
    {
        $roles = [];
        foreach (DefaultAdminRoleName::cases() as $defaultRoleName) {
            $roles[$defaultRoleName->value] = [];
        }

        $keyRoles = array_keys($roles);

        foreach ($permissionsConfig as $permissionConfig) {
            foreach ($permissionConfig['roles'] as $roleName) {
                if (in_array($roleName, $keyRoles)) {
                    $roles[$roleName][] = $permissionConfig['name'];
                }
            }
        }

        foreach ($roles as $roleName => $permissions) {
            $role = $roleRepository->findByName($roleName);

            if ($role === null) {
                throw new RoleNotFoundException($roleName);
            }

            $role->syncPermissions($permissions);
            $roleRepository->save($role);
        }
    }

    private function createRoles(RoleRepositoryInterface $roleRepository): void
    {
        foreach (DefaultAdminRoleName::cases() as $defaultRoleName) {
            $role = Role::create($defaultRoleName->value, Guard::ADMIN, true);

            $roleRepository->createOrUpdate($role);
        }
    }

    public function syncSystemRoles(): void
    {
        $defaultRoles = DefaultAdminRoleName::cases();

        foreach ($defaultRoles as $systemRole) {
        }
    }
}
