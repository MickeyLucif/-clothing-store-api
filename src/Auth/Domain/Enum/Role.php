<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Enum;

enum Role: string
{
    case CUSTOMER = 'Customer';
    case ADMIN = 'Admin';
    case MANAGER = 'Manager';
}
