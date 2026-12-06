<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Action\Admin;

use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;

final readonly class DeleteProductAction
{
    public function __construct(
        private ProductRepositoryInterface $products,
    ) {
    }

    public function __invoke(Product $product): void
    {
        $this->products->delete($product);
    }
}
