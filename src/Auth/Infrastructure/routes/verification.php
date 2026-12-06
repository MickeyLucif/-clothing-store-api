<?php

declare(strict_types=1);

use Clothing\Auth\Infrastructure\Controller\Customer\Auth\ResendEmailVerificationController;
use Clothing\Auth\Infrastructure\Controller\Customer\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::post('auth/email/verification-notification', ResendEmailVerificationController::class)
    ->middleware('throttle:6,1')
    ->name('verification.send');

Route::get('email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');
