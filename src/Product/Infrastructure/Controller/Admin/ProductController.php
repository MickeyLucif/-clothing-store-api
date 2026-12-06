<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Controller\Admin;

use App\Http\Controllers\Controller;
use Clothing\Product\Application\Action\Admin\CreateProductAction;
use Clothing\Product\Application\Action\Admin\DeleteProductAction;
use Clothing\Product\Application\Action\Admin\GetProductsAction;
use Clothing\Product\Application\Action\Admin\UpdateProductAction;
use Clothing\Product\Infrastructure\Persistense\Mapper\ProductMapper;
use Clothing\Product\Infrastructure\Persistense\Model\EloquentProduct;
use Clothing\Product\Infrastructure\Request\Admin\StoreProductRequest;
use Clothing\Product\Infrastructure\Request\Admin\UpdateProductRequest;
use Clothing\Product\Infrastructure\Request\IndexProductRequest;
use Clothing\Product\Infrastructure\Resource\Admin\ProductResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function index(IndexProductRequest $request, GetProductsAction $action): JsonResponse
    {
        $context = $request->toDto();

        $products = $action($context);

        return new JsonResponse(
            data: ProductResource::collection($products),
            status: Response::HTTP_OK,
        );
    }

    public function show(EloquentProduct $product, ProductMapper $mapper): JsonResponse
    {
        return new JsonResponse(
            data: ProductResource::make($mapper->toDomain($product)),
            status: Response::HTTP_OK,
        );
    }

    public function store(StoreProductRequest $request, CreateProductAction $action): JsonResponse
    {
        $context = $request->toDto();

        $created = $action($context);

        return new JsonResponse(
            data: ProductResource::make($created),
            status: Response::HTTP_CREATED,
        );
    }

    public function update(
        EloquentProduct $product,
        UpdateProductRequest $request,
        UpdateProductAction $action,
        ProductMapper $mapper,
    ): JsonResponse {
        $context = $request->toDto();

        $context->withProduct($mapper->toDomain($product));

        $updated = $action($context);

        return new JsonResponse(
            data: ProductResource::make($updated),
            status: Response::HTTP_OK,
        );
    }

    public function destroy(EloquentProduct $product, DeleteProductAction $action, ProductMapper $mapper): JsonResponse
    {
        $action($mapper->toDomain($product));

        return new JsonResponse(
            status: Response::HTTP_NO_CONTENT,
        );
    }
}
