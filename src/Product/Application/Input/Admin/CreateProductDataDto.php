<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Input\Admin;

use Spatie\LaravelData\Dto;

class CreateProductDataDto extends Dto
{
    public string $title;

    public ?string $slug;

    public string $description;

    public string $price;

    public int $stock;
}
