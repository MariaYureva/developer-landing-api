<?php

use App\Http\Middleware\LogApiRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Глобально, чтобы фиксировать и 404 на несовпавшие маршруты;
        // сама запись — в terminate() с фильтром по api/* (см. класс).
        $middleware->append(LogApiRequests::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Единый JSON-формат ошибок для API: {"success": false, "error": {...}}
        $exceptions->render(function (ValidationException $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'validation_failed',
                    'message' => 'Переданные данные не прошли валидацию.',
                    'details' => $e->errors(),
                ],
            ], 422);
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $retryAfter = $e->getHeaders()['Retry-After'] ?? null;

            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'rate_limited',
                    'message' => 'Слишком много запросов. Попробуйте позже.',
                    'retry_after_seconds' => $retryAfter !== null ? (int) $retryAfter : null,
                ],
            ], 429, $e->getHeaders());
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();

                return response()->json([
                    'success' => false,
                    'error' => [
                        'code' => match ($status) {
                            404 => 'not_found',
                            405 => 'method_not_allowed',
                            default => 'http_error',
                        },
                        'message' => $e->getMessage() !== '' ? $e->getMessage() : 'Ошибка запроса.',
                    ],
                ], $status, $e->getHeaders());
            }

            report($e);

            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'internal_error',
                    'message' => 'Внутренняя ошибка сервера.',
                ],
            ], 500);
        });
    })->create();
