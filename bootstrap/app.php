<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\Role;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: realpath(__DIR__.'/..'))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {        //

        $middleware->append(RedirectIfAuthenticated::class);
        $middleware->append(SetLocale::class);
        $middleware->alias([
            'role' => Role::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
