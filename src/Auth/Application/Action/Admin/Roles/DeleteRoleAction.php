<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Role;

final readonly class DeleteRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $roles,
    ) {
    }

    public function __invoke(Role $role): void
    {
        $this->roles->delete($role);
    }
}
