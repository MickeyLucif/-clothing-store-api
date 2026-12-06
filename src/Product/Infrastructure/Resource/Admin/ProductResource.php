<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Resource\Admin;

use Clothing\Product\Domain\Entity\Product;
use JsonSerializable;

final readonly class ProductResource implements JsonSerializable
{
    private function __construct(
        private Product $product,
    ) {
    }

    public static function make(Product $product): self
    {
        return new self($product);
    }

    /**
     * @param  array<int, Product>  $products
     * @return array<int, self>
     */
    public static function collection(array $products): array
    {
        return array_map(self::make(...), $products);
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'id' => (int) $this->product->id(),
            'title' => $this->product->title(),
            'slug' => $this->product->slug()->value(),
            'description' => $this->product->description(),
            'price' => $this->product->price()->toDecimal(),
            'stock' => $this->product->stock(),
            'in_stock' => $this->product->isInStock(),
            'is_published' => $this->product->isPublished(),
        ];
    }
}
