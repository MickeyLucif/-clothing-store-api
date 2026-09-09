<?php

declare(strict_types=1);

namespace App\Actions\Admin\Roles;

use App\Models\Role;
use App\Services\RoleService;

final readonly class DeleteRoleAction
{
    public function __construct(
        private RoleService $roleService,
    ) {}

    public function __invoke(Role $role): void
    {
        $this->roleService->delete($role);
    }
}
