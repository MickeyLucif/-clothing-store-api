<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Action\Admin;

use Clothing\Product\Application\Input\SearchProductsDataDto;
use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;

final readonly class GetProductsAction
{
    public function __construct(
        private ProductRepositoryInterface $products,
    ) {
    }

    /** @return array<int, Product> */
    public function __invoke(SearchProductsDataDto $context): array
    {
        return $this->products->all($context->search);
    }
}
