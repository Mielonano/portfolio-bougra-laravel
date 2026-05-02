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
        // No custom middleware needed for this portfolio app
        // The 'auth' and 'guest' middleware are built-in to Laravel
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
