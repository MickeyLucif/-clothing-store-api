<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Entity;

use Clothing\Product\Domain\Exception\InvalidProductStockException;
use Clothing\Product\Domain\Exception\InvalidProductTitleException;
use Clothing\Product\Domain\Exception\PublishedProductPriceException;
use Clothing\Product\Domain\ValueObject\Price;
use Clothing\Product\Domain\ValueObject\ProductSlug;

final class Product
{
    private const int MAX_TITLE_LENGTH = 255;

    private function __construct(
        private readonly ?int $id,
        private string $title,
        private readonly ProductSlug $slug,
        private string $description,
        private Price $price,
        private int $stock,
        private bool $isPublished,
    ) {
    }

    public static function create(
        string $title,
        ProductSlug $slug,
        string $description,
        Price $price,
        int $stock,
    ): self {
        return new self(
            id: null,
            title: self::assertValidTitle($title),
            slug: $slug,
            description: trim($description),
            price: $price,
            stock: self::assertValidStock($stock),
            isPublished: false,
        );
    }

    public static function reconstitute(
        int $id,
        string $title,
        ProductSlug $slug,
        string $description,
        Price $price,
        int $stock,
        bool $isPublished,
    ): self {
        return new self($id, $title, $slug, $description, $price, $stock, $isPublished);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function slug(): ProductSlug
    {
        return $this->slug;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function price(): Price
    {
        return $this->price;
    }

    public function stock(): int
    {
        return $this->stock;
    }

    public function isPublished(): bool
    {
        return $this->isPublished;
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function rename(string $title): void
    {
        $this->title = self::assertValidTitle($title);
    }

    public function describe(string $description): void
    {
        $this->description = trim($description);
    }

    /**
     * @throws PublishedProductPriceException
     */
    public function changePrice(Price $price): void
    {
        if ($this->isPublished && $price->isZero()) {
            throw new PublishedProductPriceException($this->slug->value());
        }

        $this->price = $price;
    }

    public function changeStock(int $stock): void
    {
        $this->stock = self::assertValidStock($stock);
    }

    /**
     * @throws PublishedProductPriceException
     */
    public function publish(): void
    {
        if ($this->price->isZero()) {
            throw new PublishedProductPriceException($this->slug->value());
        }

        $this->isPublished = true;
    }

    public function unpublish(): void
    {
        $this->isPublished = false;
    }

    public function isPersisted(): bool
    {
        return $this->id !== null;
    }

    public function equals(self $other): bool
    {
        return $this->id !== null && $this->id === $other->id;
    }

    private static function assertValidTitle(string $title): string
    {
        $title = trim($title);

        if ($title === '' || mb_strlen($title) > self::MAX_TITLE_LENGTH) {
            throw new InvalidProductTitleException($title);
        }

        return $title;
    }

    private static function assertValidStock(int $stock): int
    {
        if ($stock < 0) {
            throw new InvalidProductStockException($stock);
        }

        return $stock;
    }
}
