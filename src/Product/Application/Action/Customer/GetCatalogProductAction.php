<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Action\Customer;

use Clothing\Product\Application\Input\Customer\GetCatalogProductDataDto;
use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;
use Clothing\Product\Domain\Exception\InvalidProductSlugException;
use Clothing\Product\Domain\Exception\ProductNotFoundException;
use Clothing\Product\Domain\ValueObject\ProductSlug;

final readonly class GetCatalogProductAction
{
    public function __construct(
        private ProductRepositoryInterface $products,
    ) {
    }

    /**
     * Unpublished products and malformed slugs are both reported as
     * "not found" so the catalog never reveals that a draft exists.
     *
     * @throws ProductNotFoundException
     */
    public function __invoke(GetCatalogProductDataDto $context): Product
    {
        $slug = $context->slug;

        try {
            $product = $this->products->findPublishedBySlug(ProductSlug::fromString($slug));
        } catch (InvalidProductSlugException) {
            $product = null;
        }

        return $product ?? throw new ProductNotFoundException($slug);
    }
}
