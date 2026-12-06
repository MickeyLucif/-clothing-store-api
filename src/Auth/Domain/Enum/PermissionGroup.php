<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Enum;

enum PermissionGroup: string
{
    case ROLES_MANAGEMENT = 'auth.roles_management';
    case PERMISSIONS_MANAGEMENT = 'auth.permissions_management';
    case USERS_MANAGEMENT = 'auth.users_management';
}
