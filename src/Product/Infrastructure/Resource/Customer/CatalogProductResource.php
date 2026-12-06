<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Resource\Customer;

use Clothing\Product\Domain\Entity\Product;
use JsonSerializable;

/**
 * Public catalog view: exposes availability, not the exact stock count
 * or the internal identifier.
 */
final readonly class CatalogProductResource implements JsonSerializable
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
            'slug' => $this->product->slug()->value(),
            'title' => $this->product->title(),
            'description' => $this->product->description(),
            'price' => $this->product->price()->toDecimal(),
            'in_stock' => $this->product->isInStock(),
        ];
    }
}
