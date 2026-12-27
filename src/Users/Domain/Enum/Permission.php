<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Enum;

enum Permission: string
{
    /**
     * @see PermissionGroup::MANAGERS_MANAGEMENT
     */
    case VIEW_MANAGERS = 'users.managers_view';
    case CREATE_MANAGERS = 'users.managers_create';
    case UPDATE_MANAGERS = 'users.managers_update';
    case DELETE_MANAGERS = 'users.managers_delete';
}
