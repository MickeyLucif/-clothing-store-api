<?php

declare(strict_types=1);

namespace App\Providers;

use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(static function (Authenticatable $user, string $ability): ?bool {
            if (! $user instanceof EloquentAdmin && ! $user instanceof EloquentUser) {
                return null;
            }

            /** @var list<array{name: string}> $permissions */
            $permissions = config('permissions', []);

            if (! in_array($ability, array_column($permissions, 'name'), true)) {
                return null;
            }

            return $user->hasPermissionTo($ability);
        });
    }
}
