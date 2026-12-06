<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Input\Customer;

use Spatie\LaravelData\Dto;

class GetCatalogProductDataDto extends Dto
{
    public string $slug;
}
