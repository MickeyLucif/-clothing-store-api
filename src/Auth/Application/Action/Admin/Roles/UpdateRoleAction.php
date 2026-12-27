<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\UpdateRoleDataDto;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Exception\Role\InvalidRoleNameException;
use Clothing\Auth\Domain\Exception\Role\OwnRoleModificationException;
use Clothing\Auth\Domain\Exception\Role\PermissionEscalationException;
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
     * @throws OwnRoleModificationException
     * @throws PermissionEscalationException
     * @throws InvalidRoleNameException
     */
    public function __invoke(UpdateRoleDataDto $context): Role
    {
        $role = $context->role;

        $this->checkCanUserUpdateSystemRole($role, $context->user);
        $this->checkNotOwnRole($role, $context->user);

        $permissions = [];

        foreach ($context->permissions as $module => $names) {
            foreach ($names as $name) {
                $permissions[] = $module.'.'.$name;
            }
        }

        $permissions = array_values(array_unique($permissions));

        $this->checkCanGrant($role, $permissions, $context->user);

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

    /**
     * @throws OwnRoleModificationException
     */
    private function checkNotOwnRole(Role $role, Admin $admin): void
    {
        if ($admin->hasRole($role->name())) {
            throw new OwnRoleModificationException();
        }
    }

    /**
     * A super admin grants anything; everyone else only grants what they hold.
     * Revoking is always allowed.
     *
     * @param  array<int, string>  $permissions
     *
     * @throws PermissionEscalationException
     */
    private function checkCanGrant(Role $role, array $permissions, Admin $admin): void
    {
        if ($admin->isSuperAdmin()) {
            return;
        }

        $added = array_diff($permissions, $role->permissions());
        $notHeld = array_values(array_filter(
            $added,
            fn (string $permission): bool => !$admin->hasPermissionTo($permission),
        ));

        if ($notHeld !== []) {
            throw new PermissionEscalationException($notHeld);
        }
    }
}
