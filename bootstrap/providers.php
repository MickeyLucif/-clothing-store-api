<?php

use App\Providers\AppServiceProvider;
use Clothing\Auth\Infrastructure\AuthServiceProvider;
use Clothing\Product\Infrastructure\ProductServiceProvider;
use Clothing\Users\Infrastructure\UsersServiceProvider;

return [
    AppServiceProvider::class,
    AuthServiceProvider::class,
    ProductServiceProvider::class,
    UsersServiceProvider::class,
];
