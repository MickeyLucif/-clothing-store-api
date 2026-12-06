<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Input\Admin\Roles;

use Clothing\Auth\Domain\Enum\Guard;
use Spatie\LaravelData\Dto;

class GetRolesDataDto extends Dto
{
    public ?Guard $guard;

    public ?string $search;
}
