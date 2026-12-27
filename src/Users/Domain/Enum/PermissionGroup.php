<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Enum;

enum PermissionGroup: string
{
    case MANAGERS_MANAGEMENT = 'users.managers_management';
}
