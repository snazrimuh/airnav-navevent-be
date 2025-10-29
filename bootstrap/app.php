<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware yang digunakan dalam aplikasi
        $middleware->alias([
            'role'    => \App\Http\Middleware\CheckRole::class,
            'admin'   => \App\Http\Middleware\AdminMiddleware::class,
            'peserta' => \App\Http\Middleware\PesertaMiddleware::class,
        ]);

        // Middleware untuk Sanctum (autentikasi API)
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
