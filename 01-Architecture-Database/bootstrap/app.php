<?php

use App\Foundation\Application;
use App\Http\Middleware\VerifierParent;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$root = dirname(__DIR__, 2);
$routes = $root.'/02-Backend-API/routes';

return Application::configure(basePath: $root)
    ->withRouting(
        web: $routes.'/web.php',
        api: $routes.'/api.php',
        commands: $routes.'/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['verifier.parent' => VerifierParent::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
