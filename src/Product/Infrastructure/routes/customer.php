<?php

declare(strict_types=1);

use Clothing\Product\Infrastructure\Controller\Customer\CatalogProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('products')
    ->name('products.')
    ->group(function (): void {
        Route::get('/', [CatalogProductController::class, 'index'])->name('index');
        Route::get('/{slug}', [CatalogProductController::class, 'show'])->name('show');
    });
