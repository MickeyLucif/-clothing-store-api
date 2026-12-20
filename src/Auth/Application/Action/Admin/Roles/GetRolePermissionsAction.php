<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Domain\Contracts\PermissionRepositoryInterface;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Permission;
use Clothing\Auth\Domain\Exception\Role\RoleNotFoundException;

final readonly class GetRolePermissionsAction
{
    public function __construct(
        private RoleRepositoryInterface $roleRepository,
        private PermissionRepositoryInterface $permissionRepository,
    ) {
    }

    /**
     * @return array{available: array<int, string>, granted: array<int, string>}
     *
     * @throws RoleNotFoundException
     */
    public function __invoke(string $slug): array
    {
        $role = $this->roleRepository->findBySlug($slug);

        if (!$role) {
            throw new RoleNotFoundException($slug);
        }

        $rolePermissions = $role->permissions();

        $allPermissions = array_map(
            fn (Permission $permission): string => $permission->name(),
            $this->permissionRepository->all(),
        );

        return [
            'granted' => $rolePermissions,
            'available' => $allPermissions,
        ];
    }
}
