<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, $request) {
            $status  = 500;
            $message = 'Something went wrong. Please try again later.';

            // if ($e instanceof ApiException) {
            //     return response()->json([
            //         'status'  => false,
            //         'message' => $e->getMessage(),
            //     ], $e->getStatus());
            // }
            // 422 Validation
            if ($e instanceof ValidationException) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation error',
                    'errors'  => $e->errors(),
                ], 422);
            }

            // 401 Unauthenticated
            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            // 429 Too Many Requests
            if ($e instanceof ThrottleRequestsException) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Too many requests. Please slow down.',
                ], 429);
            }

            // 404 Model not found
            if ($e instanceof ModelNotFoundException) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Resource not found.',
                ], 404);
            }

            // 405 Method not allowed
            if ($e instanceof MethodNotAllowedHttpException) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Method not allowed.',
                ], 405);
            }

            // HTTP exceptions (403, 404, etc)
            if ($e instanceof HttpExceptionInterface) {
                $status  = $e->getStatusCode();
                $message = $e->getMessage()
                    ?: Response::$statusTexts[$status] ?? $message;
            }

            // Fallback 500
            return response()->json([
                'status'  => false,
                'message' => app()->isProduction()
                    ? $message
                    : $e->getMessage(),
                'file'    => app()->isProduction() ? null : $e->getFile(),
                'line'    => app()->isProduction() ? null : $e->getLine(),
            ], $status);
        });
    })->create();
