<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Controller\Customer;

use App\Http\Controllers\Controller;
use Clothing\Product\Application\Action\Customer\GetCatalogProductAction;
use Clothing\Product\Application\Action\Customer\GetCatalogProductsAction;
use Clothing\Product\Application\Input\Customer\GetCatalogProductDataDto;
use Clothing\Product\Infrastructure\Request\IndexProductRequest;
use Clothing\Product\Infrastructure\Resource\Customer\CatalogProductResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CatalogProductController extends Controller
{
    public function index(IndexProductRequest $request, GetCatalogProductsAction $action): JsonResponse
    {
        $context = $request->toDto();

        $products = $action($context);

        return new JsonResponse(
            data: CatalogProductResource::collection($products),
            status: Response::HTTP_OK,
        );
    }

    public function show(string $slug, GetCatalogProductAction $action): JsonResponse
    {
        $context = GetCatalogProductDataDto::from([
            'slug' => $slug,
        ]);

        $product = $action($context);

        return new JsonResponse(
            data: CatalogProductResource::make($product),
            status: Response::HTTP_OK,
        );
    }
}
