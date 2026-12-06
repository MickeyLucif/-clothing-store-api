<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Input;

use Spatie\LaravelData\Dto;

class SearchProductsDataDto extends Dto
{
    public ?string $search;
}
