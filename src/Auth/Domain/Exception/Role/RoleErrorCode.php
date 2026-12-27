<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Role;

enum RoleErrorCode: string
{
    case INVALID_ROLE_NAME = 'INVALID_ROLE_NAME';

    case SYSTEM_ROLE_MODIFICATION = 'SYSTEM_ROLE_MODIFICATION';

    case ROLE_NOT_FOUND = 'ROLE_NOT_FOUND';

    case OWN_ROLE_MODIFICATION = 'OWN_ROLE_MODIFICATION';

    case PERMISSION_ESCALATION = 'PERMISSION_ESCALATION';
}
