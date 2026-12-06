<?php

declare(strict_types=1);

use Clothing\Shared\Infrastructure\Middleware\ForceJsonResponse;
use Clothing\Shared\Infrastructure\Service\ExceptionRenderer;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting()
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            ForceJsonResponse::class,
        ]);

        $middleware->redirectGuestsTo(static fn (): ?string => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(
            static fn (Throwable $exception, Request $request) => (new ExceptionRenderer())($exception),
        );
    })->create();
