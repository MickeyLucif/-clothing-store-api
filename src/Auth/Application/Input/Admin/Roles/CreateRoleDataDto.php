<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Input\Admin\Roles;

use Clothing\Auth\Domain\Enum\Guard;
use Spatie\LaravelData\Dto;

class CreateRoleDataDto extends Dto
{
    public string $name;

    public Guard $guard;
}
