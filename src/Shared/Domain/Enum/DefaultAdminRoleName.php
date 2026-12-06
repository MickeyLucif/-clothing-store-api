<?php

declare(strict_types=1);

namespace Clothing\Shared\Domain\Enum;

enum DefaultAdminRoleName: string
{
    case SUPER_ADMIN = 'Super Admin';
    case ADMIN = 'Admin';
    case MANAGER = 'Manager';
}
