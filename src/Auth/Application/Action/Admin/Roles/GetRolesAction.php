<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Action\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\GetRolesDataDto;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Entity\Role;

final readonly class GetRolesAction
{
    public function __construct(
        private RoleRepositoryInterface $rolesRepository,
    ) {
    }

    /**
     * Roles the signed-in admin may grant; filtered by the repository query.
     *
     * @return array<int, Role>
     */
    public function __invoke(GetRolesDataDto $context): array
    {
        return $this->rolesRepository->allForGuard($context->guard, $context->search, $context->user);
    }
}
