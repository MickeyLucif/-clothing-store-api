<?php

declare(strict_types=1);

use Clothing\Users\Domain\Enum\Permission;
use Clothing\Users\Infrastructure\Controller\Admin\ManagerController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')
    ->prefix('managers')
    ->name('managers.')
    ->group(function (): void {
        Route::get('/', [ManagerController::class, 'index'])
            ->middleware('can:'.Permission::VIEW_MANAGERS->value)
            ->name('index');

        Route::get('/{manager}', [ManagerController::class, 'show'])
            ->whereNumber('manager')
            ->middleware('can:'.Permission::VIEW_MANAGERS->value)
            ->name('show');

        Route::post('/', [ManagerController::class, 'store'])
            ->middleware('can:'.Permission::CREATE_MANAGERS->value)
            ->name('store');

        Route::patch('/{manager}', [ManagerController::class, 'update'])
            ->whereNumber('manager')
            ->middleware('can:'.Permission::UPDATE_MANAGERS->value)
            ->name('update');

        Route::delete('/{manager}', [ManagerController::class, 'destroy'])
            ->whereNumber('manager')
            ->middleware('can:'.Permission::DELETE_MANAGERS->value)
            ->name('destroy');
    });
