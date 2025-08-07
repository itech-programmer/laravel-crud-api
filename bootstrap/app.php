<?php

use App\Contracts\ApiResponseServiceInterface;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('api')
                ->prefix('api/v1')
                ->namespace('App\Http\Controllers\Api\V1')
                ->group(base_path('routes/api/v1.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ValidationException $exception, $request) {
            return app(ApiResponseServiceInterface::class)
                ->validationErrorResponse($exception->errors(), $exception->validator->getData());
        });

        $exceptions->render(function (NotFoundHttpException $e, $request) {
            return app(ApiResponseServiceInterface::class)
                ->error('Route not found', [], 404);
        });

        $exceptions->render(function (Throwable $exception, $request) {
            return app(ApiResponseServiceInterface::class)
                ->error($exception->getMessage(), [], 500);
        });
    })->create();
