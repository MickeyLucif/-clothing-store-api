<?php

use Clothing\Auth\Domain\Enum\Permission;
use Clothing\Auth\Domain\Enum\PermissionGroup;
use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;

return [
    [
        'name' => Permission::VIEW_ROLES->value,
        'description' => 'View roles',
        'group' => PermissionGroup::ROLES_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::CREATE_ROLES->value,
        'description' => 'Create roles',
        'group' => PermissionGroup::ROLES_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::UPDATE_ROLES->value,
        'description' => 'Update roles',
        'group' => PermissionGroup::ROLES_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::DELETE_ROLES->value,
        'description' => 'Delete roles',
        'group' => PermissionGroup::ROLES_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::VIEW_PERMISSIONS->value,
        'description' => 'View permissions',
        'group' => PermissionGroup::PERMISSIONS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::CREATE_PERMISSIONS->value,
        'description' => 'Create permissions',
        'group' => PermissionGroup::PERMISSIONS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::UPDATE_PERMISSIONS->value,
        'description' => 'Update permissions',
        'group' => PermissionGroup::PERMISSIONS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::DELETE_PERMISSIONS->value,
        'description' => 'Delete permissions',
        'group' => PermissionGroup::PERMISSIONS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::VIEW_USERS->value,
        'description' => 'View users',
        'group' => PermissionGroup::USERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::CREATE_USERS->value,
        'description' => 'Create users',
        'group' => PermissionGroup::USERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::UPDATE_USERS->value,
        'description' => 'Update users',
        'group' => PermissionGroup::USERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],
    [
        'name' => Permission::DELETE_USERS->value,
        'description' => 'Delete users',
        'group' => PermissionGroup::USERS_MANAGEMENT->value,
        'roles' => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
        ],
    ],

];
