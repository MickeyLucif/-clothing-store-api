<?php

use Clothing\Product\Domain\Enum\Permission;
use Clothing\Product\Domain\Enum\PermissionGroup;
use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;

return [
    [
        "name" => Permission::VIEW_PRODUCTS->value,
        "description" => "View products",
        "group" => PermissionGroup::PRODUCTS_MANAGEMENT->value,
        "roles" => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
            DefaultAdminRoleName::MANAGER->value,
        ]
    ],
    [
        "name" => Permission::CREATE_PRODUCTS->value,
        "description" => "Create products",
        "group" => PermissionGroup::PRODUCTS_MANAGEMENT->value,
        "roles" => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
            DefaultAdminRoleName::MANAGER->value,
        ]
    ],
    [
        "name" => Permission::UPDATE_PRODUCTS->value,
        "description" => "Update products",
        "group" => PermissionGroup::PRODUCTS_MANAGEMENT->value,
        "roles" => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
            DefaultAdminRoleName::MANAGER->value,
        ]
    ],
    [
        "name" => Permission::DELETE_PRODUCTS->value,
        "description" => "Delete products",
        "group" => PermissionGroup::PRODUCTS_MANAGEMENT->value,
        "roles" => [
            DefaultAdminRoleName::SUPER_ADMIN->value,
            DefaultAdminRoleName::ADMIN->value,
            DefaultAdminRoleName::MANAGER->value,
        ]
    ]
];
