<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Exception\Role\RoleNotFoundException;

final readonly class GetRolePermissionsAction
{
    public function __construct(
        private RoleRepositoryInterface $roleRepository,
    ) {
    }

    /**
     * @throws RoleNotFoundException
     */
    public function __invoke(string $slug): Role
    {
        $role = $this->roleRepository->findBySlug($slug);

        if (!$role) {
            throw new RoleNotFoundException($slug);
        }

        return $role;
    }
}
