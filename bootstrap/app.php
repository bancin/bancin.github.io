<?php

/**
 * Bootstrap Application
 * 
 * File ini adalah entry point untuk aplikasi Laravel.
 * Di sini kita membuat instance aplikasi dan mendaftarkan
 * service providers yang diperlukan.
 * 
 * @package Education CMS
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Middleware untuk web routes
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Middleware aliases untuk role-based access control
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'editor' => \App\Http\Middleware\EditorMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom exception handling untuk CMS
        $exceptions->render(function (Throwable $e, $request) {
            // Handle 404 errors dengan custom page
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Resource not found'], 404);
                }
                return response()->view('errors.404', [], 404);
            }

            // Handle 403 errors untuk unauthorized access
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Access denied'], 403);
                }
                return response()->view('errors.403', [], 403);
            }
        });
    })->create();

