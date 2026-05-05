<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureUserIsNotSuspended;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role'         => RoleMiddleware::class,
            'not_suspended' => EnsureUserIsNotSuspended::class,
        ]);

        // Apply suspension check to all authenticated web and API requests
        $middleware->appendToGroup('web', EnsureUserIsNotSuspended::class);
        $middleware->appendToGroup('api', EnsureUserIsNotSuspended::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
