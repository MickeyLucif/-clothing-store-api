<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Contracts;

use Clothing\Product\Domain\Entity\Product;
use Clothing\Product\Domain\ValueObject\ProductSlug;

interface ProductRepositoryInterface
{
    public function save(Product $product): Product;

    public function findById(int $id): ?Product;

    public function findPublishedBySlug(ProductSlug $slug): ?Product;

    public function existsBySlug(ProductSlug $slug): bool;

    /** @return array<int, Product> */
    public function all(?string $search = null): array;

    /** @return array<int, Product> */
    public function allPublished(?string $search = null): array;

    public function delete(Product $product): void;
}
