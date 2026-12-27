<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure;

use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Users\Domain\Contracts\ManagerRepositoryInterface;
use Clothing\Users\Infrastructure\Persistense\Repository\ManagerRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class UsersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ManagerRepositoryInterface::class, ManagerRepository::class);
    }

    public function boot(): void
    {
        $this->bindRouteParameters();
        $this->loadRoutes();
        $this->loadConfig();
    }

    /**
     * `{manager}` is any admin panel account, looked up by id.
     */
    private function bindRouteParameters(): void
    {
        Route::bind('manager', fn (string $value): EloquentAdmin => EloquentAdmin::query()
            ->whereKey((int) $value)
            ->firstOrFail());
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
            });
    }

    private function loadConfig(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/permissions.php', 'permissions');
    }
}
