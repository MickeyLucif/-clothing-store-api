<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Input\Admin\Admins;

use Spatie\LaravelData\Dto;

class CreateAdminDataDto extends Dto
{
    public string $name;

    public string $email;

    public string $password;
}
