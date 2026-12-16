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
        // Formularios públicos de las herramientas: protegidos con campo trampa y límite de envíos,
        // sin depender de la sesión (evita fallos por página abierta mucho tiempo o en caché).
        $middleware->validateCsrfTokens(except: ['servicios/*/solicitud', 'examen/*']);
        // Detrás de Vercel el TLS termina en el proxy: se confía en sus cabeceras para generar enlaces https.
        if (env('VERCEL')) {
            $middleware->trustProxies(at: '*');
        }
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
