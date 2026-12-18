<?php

use App\Http\Middleware\EnsureSchoolAdmin;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'school-admin' => EnsureSchoolAdmin::class,
            'super-admin' => EnsureSuperAdmin::class,
        ]);
        $middleware->redirectGuestsTo(
            fn (Request $request) => match (true) {
                $request->routeIs('school-manager.*') => route('school-admin.login'),
                $request->routeIs('super-admin.*') => route('super-admin.login'),
                default => route('home'),
            }
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
