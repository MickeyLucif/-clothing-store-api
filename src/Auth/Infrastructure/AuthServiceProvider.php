<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure;

use Carbon\CarbonInterval;
use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Application\Port\TransactionManagerInterface;
use Clothing\Auth\Application\Port\UserEventDispatcherInterface;
use Clothing\Auth\Domain\Contracts\AdminRepositoryInterface;
use Clothing\Auth\Domain\Contracts\PermissionRepositoryInterface;
use Clothing\Auth\Domain\Contracts\RoleRepositoryInterface;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Infrastructure\Console\Commands\CreateAdminCommand;
use Clothing\Auth\Infrastructure\Console\Commands\SyncRolePermissionsCommand;
use Clothing\Auth\Infrastructure\Persistense\Repository\AdminRepository;
use Clothing\Auth\Infrastructure\Persistense\Repository\PermissionRepository;
use Clothing\Auth\Infrastructure\Persistense\Repository\RoleRepository;
use Clothing\Auth\Infrastructure\Persistense\Repository\UserRepository;
use Clothing\Auth\Infrastructure\Service\AuthService;
use Clothing\Auth\Infrastructure\Service\TransactionManager;
use Clothing\Auth\Infrastructure\Service\UserEventDispatcher;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

final class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configurePassport();
        $this->registerRateLimiters();
        $this->registerCommands();
        $this->loadConfig();
        $this->loadRoutes();
        $this->loadMigrationsFrom(__DIR__.'/Database/migrations');
    }

    public function register(): void
    {
        // Only personal access tokens are used; the OAuth endpoints stay off.
        Passport::ignoreRoutes();

        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(TransactionManagerInterface::class, TransactionManager::class);
        $this->app->bind(UserEventDispatcherInterface::class, UserEventDispatcher::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(AdminRepositoryInterface::class, AdminRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    private function configurePassport(): void
    {
        Passport::personalAccessTokensExpireIn(
            CarbonInterval::minutes((int) config('passport.personal_access_token_ttl')),
        );
    }

    private function registerRateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {

            return Limit::perMinute(5)
                ->by($request->string('email'.'|'.$request->ip()));
        });
    }

    private function registerCommands(): void
    {
        $this->commands([
            CreateAdminCommand::class,
            SyncRolePermissionsCommand::class,
        ]);
    }

    private function loadRoutes(): void
    {
        Route::prefix('api/v1')->middleware('api')->group(function (): void {
            Route::prefix('admin')
                ->name('admin.')
                ->group(function (): void {
                    $this->loadRoutesFrom(__DIR__.'/routes/admin.php');
                });

            Route::name('customer.')
                ->group(function (): void {
                    $this->loadRoutesFrom(__DIR__.'/routes/customer.php');
                });
        });
    }

    private function loadConfig(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/clothing.php', 'clothing');
        $this->mergeConfigFrom(__DIR__.'/config/permissions.php', 'permissions');
    }
}
