<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    ) 
    ->withMiddleware(function (Middleware $middleware) {
    // Mendaftarkan nama pendek "role" untuk RoleMiddleware
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
    })

    ->withMiddleware(function (Middleware $middleware) {
    //untuk mengizinkan callback midtrans masuk ke laravel
    $middleware->validateCsrfTokens(except: [
        'midtrans/callback',
    ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
