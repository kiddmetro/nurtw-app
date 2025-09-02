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
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias to prevent browser buttons from going back to pages already logged out from
         $middleware->alias([
        'nocache' => \App\Http\Middleware\NoCache::class,
        'mustBeLoggedIn' => \App\Http\Middleware\MustBeLoggedIn::class,
        'checkRolePrivilege' => \App\Http\Middleware\CheckRolePrivilege::class,
    ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
