<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Permission;

enum PermissionErrorCode: string
{
    case NO_PERMISSIONS_AVAILABLE_FOR_GUARD = 'NO_PERMISSIONS_AVAILABLE_FOR_GUARD';

    case INVALID_PERMISSION_NAME = 'INVALID_PERMISSION_NAME';
}
