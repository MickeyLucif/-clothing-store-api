<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Admin;

enum AdminErrorCode: string
{
    case ADMIN_NOT_FOUND = 'ADMIN_NOT_FOUND';
}
