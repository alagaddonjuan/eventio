<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
            'event.subscription' => \App\Http\Middleware\CheckEventSubscription::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\CheckSuspended::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/realtime/verify',
            'api/guest/*/check-in',
            'api/events/*/gallery',
            'rsvp/*',
            'waitlist/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            if ($response->getStatusCode() === 419 && !$request->expectsJson()) {
                return back()
                    ->withInput($request->except(['password', 'password_confirmation', '_token']))
                    ->with('error', 'Your page session expired. Please try submitting again.');
            }

            return $response;
        });
    })->create();
