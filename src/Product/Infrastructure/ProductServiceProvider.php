<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure;

use Clothing\Product\Domain\Contracts\ProductRepositoryInterface;
use Clothing\Product\Infrastructure\Persistense\Repository\ProductRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class ProductServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutes();
        $this->loadMigrationsFrom(__DIR__.'/Database/migrations');
        $this->loadConfig();
    }

    private function loadRoutes(): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(function (): void {
                Route::prefix('admin')
                    ->name('admin.')
                    ->group(function (): void {
                        $this->loadRoutesFrom(__DIR__.'/routes/admin.php');
                    });

                Route::prefix('customer')
                    ->name('customer.')
                    ->group(function (): void {
                        $this->loadRoutesFrom(__DIR__.'/routes/customer.php');
                    });
            });
    }

    private function loadConfig(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/permissions.php', 'permissions');
    }
}
