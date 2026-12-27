<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Input\Admin\Managers;

use Clothing\Users\Domain\Entity\Manager;
use Spatie\LaravelData\Dto;

class CreateManagerDataDto extends Dto
{
    public string $name;

    public string $email;

    public string $password;

    /** Slug of the role to grant. */
    public string $role;

    /** The signed-in admin. */
    public Manager $actor;
}
