<?php

declare(strict_types=1);

use Clothing\Auth\Domain\Enum\Permission as PermissionEnum;
use Clothing\Auth\Infrastructure\Controller\Admin\AuthController;
use Clothing\Auth\Infrastructure\Controller\Admin\PermissionController;
use Clothing\Auth\Infrastructure\Controller\Admin\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')
    ->name('auth.')
    ->group(function (): void {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');

        Route::middleware('auth:admin')->group(function (): void {
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('admin', [AuthController::class, 'account'])->name('admin');
        });
    });

Route::middleware('auth:admin')->group(function (): void {
    Route::prefix('roles')
        ->name('roles.')
        ->group(function (): void {
            Route::get('/', [RoleController::class, 'index'])
                ->middleware('can:'.PermissionEnum::VIEW_ROLES->value)
                ->name('index');

            Route::post('/', [RoleController::class, 'store'])
                ->middleware('can:'.PermissionEnum::CREATE_ROLES->value)
                ->name('store');

            Route::patch('/{role:slug}', [RoleController::class, 'update'])
                ->middleware('can:'.PermissionEnum::UPDATE_ROLES->value)
                ->name('update');

            Route::delete('/{role}', [RoleController::class, 'destroy'])
                ->middleware('can:'.PermissionEnum::DELETE_ROLES->value)
                ->name('destroy');
        });

    Route::prefix('roles/permissions')
        ->name('roles.permissions.')
        ->group(function (): void {
            Route::get('/', [PermissionController::class, 'index']);
        });
});
