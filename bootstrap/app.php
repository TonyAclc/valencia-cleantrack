<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserRole::class,
        ]);

        // Allow Sign Out from any tab & session-authenticated JSON /api/* calls
        $middleware->validateCsrfTokens(except: [
            'logout',
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Gracefully recover from expired CSRF tokens (419) instead of showing a dead error screen
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired. Please refresh and try again.'], 419);
            }
            return redirect()->route('login')
                ->with('info', 'Your previous session expired or was signed out in another tab. Please sign in again.');
        });

        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && !$request->expectsJson()) {
                return redirect()->route('login')
                    ->with('info', 'Your previous session expired or was signed out in another tab. Please sign in again.');
            }
            return null;
        });
    })->create();
