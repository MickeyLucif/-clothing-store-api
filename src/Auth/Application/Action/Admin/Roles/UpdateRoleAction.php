<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\UpdateRoleDataDto;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Exception\Auth\UserNotFoundException;
use Clothing\Auth\Domain\Exception\Role\InvalidRoleNameException;
use Clothing\Auth\Domain\Exception\Role\RoleNotFoundException;
use Clothing\Auth\Domain\Exception\Role\SystemRoleModificationException;

final readonly class UpdateRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $roles,
    ) {
    }

    /**
     * @throws RoleNotFoundException
     * @throws SystemRoleModificationException
     * @throws InvalidRoleNameException
     */
    public function __invoke(UpdateRoleDataDto $context): Role
    {
        $role = $context->role;

        $this->checkCanUserUpdateSystemRole($role, $context->user);

        $permissions = [];

        foreach ($context->permissions as $key => $value) {
            foreach ($value as $permission) {
                $permissions[] = $key . '.' . $permission;
            }
        }

        $role->syncPermissions($permissions);

        // A system role cannot be renamed or re-guarded by anyone, so only
        // call these when the value really changes: a request that keeps the
        // same name and guard can still update a system role's permissions.
        if (trim($context->name) !== $role->name()) {
            $role->rename($context->name);
        }

        if ($context->guard !== $role->guard()) {
            $role->changeGuard($context->guard);
        }

        return $this->roles->save($role);
    }

    private function checkCanUserUpdateSystemRole(Role $role, Admin $admin): void
    {
        if ($role->isSystem() && !$admin->isSuperAdmin()) {
            throw new SystemRoleModificationException();
        }
    }
}
