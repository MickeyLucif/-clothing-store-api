<?php

declare(strict_types=1);

use Clothing\Auth\Infrastructure\Controller\Customer\Auth\AuthenticatedAccountController;
use Clothing\Auth\Infrastructure\Controller\Customer\Auth\LoginController;
use Clothing\Auth\Infrastructure\Controller\Customer\Auth\LogoutController;
use Clothing\Auth\Infrastructure\Controller\Customer\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')
    ->name('auth.')
    ->group(function (): void {
        Route::post('register', RegisterController::class)
            ->middleware('throttle:10,1')
            ->name('register');

        Route::post('login', LoginController::class)->middleware('throttle:login')->name('login');

        Route::middleware('auth:api')->group(function (): void {
            Route::post('logout', LogoutController::class)->name('logout');

            Route::middleware('verified')->group(function (): void {
                Route::get('user', AuthenticatedAccountController::class)->name('user');
            });
        });
    });
