<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Enum;

enum Permission: string
{
    /**
     * @see PermissionGroup::ROLES_MANAGEMENT
     */
    case VIEW_ROLES = 'auth.roles_view';
    case CREATE_ROLES = 'auth.roles_create';
    case UPDATE_ROLES = 'auth.roles_update';
    case DELETE_ROLES = 'auth.roles_delete';

    /**
     * @see PermissionGroup::PERMISSIONS_MANAGEMENT
     */
    case VIEW_PERMISSIONS = 'auth.permissions_view';
    case CREATE_PERMISSIONS = 'auth.permissions_create';
    case UPDATE_PERMISSIONS = 'auth.permissions_update';
    case DELETE_PERMISSIONS = 'auth.permissions_delete';

    /**
     * @see PermissionGroup::USERS_MANAGEMENT
     */
    case VIEW_USERS = 'auth.users_view';
    case CREATE_USERS = 'auth.users_create';
    case UPDATE_USERS = 'auth.users_update';
    case DELETE_USERS = 'auth.users_delete';
}
