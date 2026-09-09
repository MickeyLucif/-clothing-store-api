<?php

declare(strict_types=1);

namespace App\Actions\Admin\Roles;

use App\DTO\Admin\Roles\UpdateRoleDataDto;
use App\Models\Role;
use App\Services\RoleService;

final readonly class UpdateRoleAction
{
    public function __construct(
        private RoleService $roleService,
    ) {}

    public function __invoke(Role $role, UpdateRoleDataDto $data): Role
    {
        return $this->roleService->update($role, $data->name, $data->guard);
    }
}
