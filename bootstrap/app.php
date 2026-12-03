<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middlewares\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'admin' => AdminMiddleware::class,
        ]);

        // Old static HTML forms post here without a CSRF token (the controller
        // has its own spam checks and the route is rate limited)
        $middleware->validateCsrfTokens(except: ['enquiry/static', 'enquiry/callback', 'isearchenquiry.aspx', 'callback.aspx']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
