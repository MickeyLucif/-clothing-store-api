<?php

use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;
use Clothing\Users\Domain\Enum\Permission;
use Clothing\Users\Domain\Enum\PermissionGroup;

return [
    [
        'name' => Permission::VIEW_MANAGERS->value,
        'description' => 'View managers',
        'group' => PermissionGroup::MANAGERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
        ],
    ],
    [
        'name' => Permission::CREATE_MANAGERS->value,
        'description' => 'Create managers',
        'group' => PermissionGroup::MANAGERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
        ],
    ],
    [
        'name' => Permission::UPDATE_MANAGERS->value,
        'description' => 'Update managers',
        'group' => PermissionGroup::MANAGERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
        ],
    ],
    [
        'name' => Permission::DELETE_MANAGERS->value,
        'description' => 'Delete managers',
        'group' => PermissionGroup::MANAGERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
        ],
    ],
];
