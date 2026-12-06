<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Input\Admin;

use Clothing\Product\Domain\Entity\Product;
use Spatie\LaravelData\Dto;

/**
 * Partial update: a null field means "leave unchanged".
 */
class UpdateProductDataDto extends Dto
{
    public ?string $title;

    public ?string $description;

    public ?string $price;

    public ?int $stock;

    public ?Product $product = null;

    public function withProduct(Product $product): void
    {
        $this->product = $product;
    }
}
