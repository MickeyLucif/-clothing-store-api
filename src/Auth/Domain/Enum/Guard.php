<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Enum;

enum Guard: string
{
    case ADMIN = 'admin';
    case API = 'api';

}
