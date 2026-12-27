<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Auth;

use Clothing\Auth\Application\Input\Admin\Admins\CreateAdminDataDto;
use Clothing\Auth\Application\Port\TransactionManagerInterface;
use Clothing\Auth\Domain\Contracts\AdminRepositoryInterface;
use Clothing\Auth\Domain\Contracts\PermissionRepositoryInterface;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Permission;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Permission\NoPermissionsAvailableException;
use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;
use Throwable;

final readonly class CreateAdminAction
{
    private const GUARD = Guard::ADMIN;

    public function __construct(
        private AdminRepositoryInterface $admins,
        private RoleRepositoryInterface $roles,
        private PermissionRepositoryInterface $permissions,
        private TransactionManagerInterface $transactions,
    ) {
    }

    /**
     * @throws Throwable
     * @throws NoPermissionsAvailableException
     */
    public function __invoke(CreateAdminDataDto $context): Admin
    {
        return $this->transactions->run(function () use ($context): Admin {
            $admin = $this->admins->save(Admin::create($context->name, $context->email, $context->password));
            $role = $this->grantAllAvailablePermissions(
                $this->roles->findOrCreate(DefaultAdminRoleName::SUPER_ADMIN->value, self::GUARD, isSystem: true),
            );

            return $this->admins->assignRole($admin, $role);
        });
    }

    /**
     * @throws NoPermissionsAvailableException
     */
    private function grantAllAvailablePermissions(Role $role): Role
    {
        $permissionNames = array_map(
            fn (Permission $permission): string => $permission->name(),
            $this->permissions->all(),
        );

        if ($permissionNames === []) {
            throw new NoPermissionsAvailableException($role->guard()->value);
        }

        $role->syncPermissions($permissionNames);

        return $this->roles->save($role);
    }
}
