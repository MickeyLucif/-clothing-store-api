<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Input\Admin\Roles;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Enum\Guard;
use Spatie\LaravelData\Dto;

class GetRolesDataDto extends Dto
{
    public ?Guard $guard;

    public ?string $search;

    // The signed-in admin: only the roles they may grant are returned
    public Admin $user;
}
