<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Action\Admin;

use Clothing\Product\Application\Input\Admin\CreateProductDataDto;
use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;
use Clothing\Product\Domain\Exception\ProductSlugAlreadyTakenException;
use Clothing\Product\Domain\ValueObject\Price;
use Clothing\Product\Domain\ValueObject\ProductSlug;
use Illuminate\Support\Str;

final readonly class CreateProductAction
{
    public function __construct(
        private ProductRepositoryInterface $products,
    ) {
    }

    /**
     * @throws ProductSlugAlreadyTakenException
     */
    public function __invoke(CreateProductDataDto $context): Product
    {
        $slug = ProductSlug::fromString($context->slug ?? Str::slug($context->title));

        if ($this->products->existsBySlug($slug)) {
            throw new ProductSlugAlreadyTakenException($slug->value());
        }

        return $this->products->save(Product::create(
            title: $context->title,
            slug: $slug,
            description: $context->description,
            price: Price::fromDecimal($context->price),
            stock: $context->stock,
        ));
    }
}
