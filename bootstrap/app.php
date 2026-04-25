<?php

use App\Http\Middleware\AgeRestriction;
use App\Http\Middleware\PageLogger;
use App\Http\Middleware\WorkingHours;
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
        // $middleware->append(AgeRestriction::class);

        $middleware->alias([
            'working.hours'=>WorkingHours::class,
            'log.page'=>PageLogger::class
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
