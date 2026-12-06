<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\CreateRoleDataDto;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Role;

final readonly class CreateRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $roles,
    ) {
    }

    public function __invoke(CreateRoleDataDto $context): Role
    {
        return $this->roles->save(Role::create($context->name, $context->guard));
    }
}
