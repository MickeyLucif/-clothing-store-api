<?php

declare(strict_types=1);

namespace Clothing\Shared\Infrastructure;

use App\Providers\AppServiceProvider;
use Clothing\Shared\Infrastructure\Database\Seeders\DatabaseSeeder;

final class SharedServiceProvider extends AppServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/Database/migrations');
    }

    public function register(): void
    {
        $this->app->bind('DatabaseSeeder', DatabaseSeeder::class);
        $this->app->bind('Database\\Seeders\\DatabaseSeeder', DatabaseSeeder::class);
    }


}
