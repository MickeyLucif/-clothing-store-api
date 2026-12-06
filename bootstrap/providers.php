<?php

use App\Providers\AppServiceProvider;
use Clothing\Auth\Infrastructure\AuthServiceProvider;
use Clothing\Product\Infrastructure\ProductServiceProvider;

return [
    AppServiceProvider::class,
    AuthServiceProvider::class,
    ProductServiceProvider::class,
];
