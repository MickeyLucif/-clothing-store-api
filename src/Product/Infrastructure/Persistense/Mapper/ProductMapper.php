<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Persistense\Mapper;

use Clothing\Product\Domain\Entity\Product;
use Clothing\Product\Domain\ValueObject\Price;
use Clothing\Product\Domain\ValueObject\ProductSlug;
use Clothing\Product\Infrastructure\Persistense\Model\EloquentProduct;

final class ProductMapper
{
    public function toDomain(EloquentProduct $model): Product
    {
        return Product::reconstitute(
            id: (int) $model->getKey(),
            title: $model->title,
            slug: ProductSlug::fromString($model->slug),
            description: $model->description,
            price: Price::fromDecimal((string) $model->price),
            stock: (int) $model->stock,
            isPublished: (bool) $model->is_published,
        );
    }

    public function toModel(Product $product): EloquentProduct
    {
        $model = $product->id() !== null
            ? EloquentProduct::query()->findOrFail($product->id())
            : new EloquentProduct();

        $model->title = $product->title();
        $model->slug = $product->slug()->value();
        $model->description = $product->description();
        $model->price = $product->price()->toDecimal();
        $model->stock = $product->stock();
        $model->is_published = $product->isPublished();

        return $model;
    }
}
