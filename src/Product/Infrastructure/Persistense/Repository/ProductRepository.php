<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Persistense\Repository;

use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Domain\Entity\Product;
use Clothing\Product\Domain\ValueObject\ProductSlug;
use Clothing\Product\Infrastructure\Persistense\Mapper\ProductMapper;
use Clothing\Product\Infrastructure\Persistense\Model\EloquentProduct;
use Illuminate\Database\Eloquent\Builder;

final class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly ProductMapper $mapper,
    ) {
    }

    public function save(Product $product): Product
    {
        $model = $this->mapper->toModel($product);
        $model->save();

        return $this->mapper->toDomain($model);
    }

    public function findById(int $id): ?Product
    {
        $model = EloquentProduct::query()->find($id);

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function findPublishedBySlug(ProductSlug $slug): ?Product
    {
        $model = EloquentProduct::query()
            ->where('slug', $slug->value())
            ->where('is_published', true)
            ->first();

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function existsBySlug(ProductSlug $slug): bool
    {
        return EloquentProduct::query()
            ->where('slug', $slug->value())
            ->exists();
    }

    public function all(?string $search = null): array
    {
        return $this->list(EloquentProduct::query(), $search);
    }

    public function allPublished(?string $search = null): array
    {
        return $this->list(EloquentProduct::query()->where('is_published', true), $search);
    }

    public function delete(Product $product): void
    {
        $id = $product->id();

        if ($id === null) {
            return;
        }

        EloquentProduct::destroy($id);
    }

    /**
     * @param  Builder<EloquentProduct>  $query
     * @return array<int, Product>
     */
    private function list(Builder $query, ?string $search): array
    {
        if ($search !== null && $search !== '') {
            $query->where('title', 'ILIKE', '%'.addcslashes($search, '%_\\').'%');
        }

        return $query->orderBy('title')
            ->get()
            ->map(fn (EloquentProduct $model): Product => $this->mapper->toDomain($model))
            ->all();
    }
}
