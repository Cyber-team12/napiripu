<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(SecurityHeadersMiddleware::class);

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'midtrans/webhook',
            'biteship/webhook',
        ]);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            // Let Inertia handle its own validation/redirect responses.
            if ($request->header('X-Inertia')) {
                return null;
            }

            $expectsJson = $request->expectsJson() || $request->wantsJson() || $request->isJson();
            $headers = $e instanceof HttpExceptionInterface ? $e->getHeaders() : [];

            $respond = static function (string $message, int $status, array $headers = []) use ($expectsJson) {
                if ($expectsJson) {
                    return response()->json(['message' => $message], $status, $headers);
                }

                return response($message, $status, [
                    ...$headers,
                    'Content-Type' => 'text/plain; charset=UTF-8',
                ]);
            };

            if ($e instanceof ValidationException) {
                if (! $expectsJson) {
                    return null;
                }

                return response()->json([
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                ], $e->status);
            }

            if ($e instanceof AuthenticationException) {
                if (! $expectsJson) {
                    return null;
                }

                return $respond('Unauthenticated.', 401);
            }

            if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
                return $respond('Resource not found.', 404, $headers);
            }

            if (
                $e instanceof TokenMismatchException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 419)
            ) {
                return $respond('CSRF token mismatch.', 419, $headers);
            }

            if (
                $e instanceof AuthorizationException
                || $e instanceof AccessDeniedHttpException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 403)
            ) {
                return $respond('Forbidden.', 403, $headers);
            }

            if ($e instanceof TooManyRequestsHttpException) {
                return $respond('Too many requests.', 429, $headers);
            }

            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $message = $status >= 500 ? 'Server Error.' : 'Request could not be processed.';

                return $respond($message, $status, $headers);
            }

            return $respond('Server Error.', 500);
        });
    })->create();
