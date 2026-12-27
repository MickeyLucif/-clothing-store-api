<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Input\Admin\Managers;

use Spatie\LaravelData\Dto;

class SearchManagersDataDto extends Dto
{
    public ?string $search;
}
