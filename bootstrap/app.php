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
        $middleware->alias([
            'barber' => \App\Http\Middleware\IsBarber::class,
        ]);

        // Redirection pour les utilisateurs non authentifiés
        $middleware->redirectGuestsTo(fn () => route('barber.login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
