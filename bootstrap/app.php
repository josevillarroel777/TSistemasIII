<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use App\Http\Middleware\PasajeroMiddleware;
use App\Http\Middleware\ConductorMiddleware;

use App\Providers\AuthServiceProvider;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias de middlewares personalizados
        $middleware->alias([
            'pasajero' => PasajeroMiddleware::class,
            'conductor' => ConductorMiddleware::class,
        ]);
    })

    ->withProviders([
        AuthServiceProvider::class, // 👈 registra tu provider de Gates
    ])

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
