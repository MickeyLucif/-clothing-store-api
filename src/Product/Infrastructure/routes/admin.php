<?php

declare(strict_types=1);

use Clothing\Product\Domain\Enum\Permission;
use Clothing\Product\Infrastructure\Controller\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')
    ->prefix('products')
    ->name('products.')
    ->group(function (): void {
        Route::get('/', [ProductController::class, 'index'])
            ->middleware('can:'.Permission::VIEW_PRODUCTS->value)
            ->name('index');

        Route::get('/{product}', [ProductController::class, 'show'])
            ->middleware('can:'.Permission::VIEW_PRODUCTS->value)
            ->name('show');

        Route::post('/', [ProductController::class, 'store'])
            ->middleware('can:'.Permission::CREATE_PRODUCTS->value)
            ->name('store');

        Route::patch('/{product}', [ProductController::class, 'update'])
            ->middleware('can:'.Permission::UPDATE_PRODUCTS->value)
            ->name('update');

        Route::delete('/{product}', [ProductController::class, 'destroy'])
            ->middleware('can:'.Permission::DELETE_PRODUCTS->value)
            ->name('destroy');
    });
