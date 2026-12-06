<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Input\Admin\Roles;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Spatie\LaravelData\Dto;

class UpdateRoleDataDto extends Dto
{
    public string $name;

    public Guard $guard;

    /** @var array<string, list<string>> */
    public array $permissions;

    public Role $role;

    public Admin $user;

}
