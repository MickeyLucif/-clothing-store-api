<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Input\Customer\Auth;

use Spatie\LaravelData\Dto;

class VerifyEmailDataDto extends Dto
{
    public int $userId;

    public string $hash;
}
