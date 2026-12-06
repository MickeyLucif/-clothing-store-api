<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Action\Customer;

use Clothing\Product\Application\Input\SearchProductsDataDto;
use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;

final readonly class GetCatalogProductsAction
{
    public function __construct(
        private ProductRepositoryInterface $products,
    ) {
    }

    /** @return array<int, Product> */
    public function __invoke(SearchProductsDataDto $context): array
    {
        return $this->products->allPublished($context->search);
    }
}
