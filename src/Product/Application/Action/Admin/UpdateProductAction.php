<?php

declare(strict_types=1);

namespace Clothing\Product\Application\Action\Admin;

use Clothing\Product\Application\Input\Admin\UpdateProductDataDto;
use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;
use Clothing\Product\Domain\Exception\InvalidProductPriceException;
use Clothing\Product\Domain\Exception\InvalidProductStockException;
use Clothing\Product\Domain\Exception\InvalidProductTitleException;
use Clothing\Product\Domain\Exception\ProductNotFoundException;
use Clothing\Product\Domain\Exception\PublishedProductPriceException;
use Clothing\Product\Domain\ValueObject\Price;

final readonly class UpdateProductAction
{
    public function __construct(
        private ProductRepositoryInterface $products,
    ) {
    }

    /**
     * @throws ProductNotFoundException
     * @throws InvalidProductTitleException
     * @throws InvalidProductPriceException
     * @throws PublishedProductPriceException
     * @throws InvalidProductStockException
     */
    public function __invoke(UpdateProductDataDto $context): Product
    {
        $product = $context->product;

        if (!$product) {
            throw new ProductNotFoundException($context->title ?? '');
        }

        if ($context->title !== null) {
            $product->rename($context->title);
        }

        if ($context->description !== null) {
            $product->describe($context->description);
        }

        if ($context->price !== null) {
            $product->changePrice(Price::fromDecimal($context->price));
        }

        if ($context->stock !== null) {
            $product->changeStock($context->stock);
        }

        return $this->products->save($product);
    }
}
