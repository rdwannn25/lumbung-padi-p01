<?php

use App\Http\Middleware\ApiRoleMiddleware;
use App\Http\Middleware\RestrictWarehouse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [RestrictWarehouse::class]);
        $middleware->prependToPriorityList(SubstituteBindings::class, RestrictWarehouse::class);
        $middleware->prependToPriorityList(SubstituteBindings::class, ApiRoleMiddleware::class);
        $middleware->alias([
            'api.role' => ApiRoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
