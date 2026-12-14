<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// En Hostinger el .env vive fuera de public_html para que el auto-deploy no lo borre.
// Sube de public_html/bootstrap a domains/<dominio>, así sirve con cualquier dominio.
$serverEnv = dirname(__DIR__, 2);
if (str_contains($serverEnv, '/domains/') && file_exists($serverEnv.'/.env')) {
    $app->useEnvironmentPath($serverEnv);
}

return $app;