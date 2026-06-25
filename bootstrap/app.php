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
        // Send unauthenticated users to the login page (Django's login_url).
        $middleware->redirectGuestsTo(fn () => route('user_profile.login'));

        // Drag-to-reorder endpoints are called via fetch(); exclude from CSRF.
        $middleware->validateCsrfTokens(except: [
            'gallery/reorder',
            'miscellany/reorder',
            'products/reorder',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
