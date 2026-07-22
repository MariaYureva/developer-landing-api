<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Логирование всех API-запросов в отдельный файл (storage/logs/api-*.log).
 *
 * Регистрируется как глобальный middleware, а запись выполняется в terminate() —
 * так в лог попадают и запросы, не совпавшие ни с одним маршрутом (404), и
 * ответы ошибок (422/429/500), которые формируются глобальным обработчиком.
 *
 * Тело запроса намеренно не логируется — чтобы персональные данные не попадали в лог.
 */
class LogApiRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('log_started_at', microtime(true));

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->is('api/*')) {
            return;
        }

        $startedAt = $request->attributes->get('log_started_at');

        Log::channel('api')->info('api.request', [
            'method' => $request->method(),
            'path' => $request->path(),
            'status' => $response->getStatusCode(),
            'duration_ms' => is_float($startedAt)
                ? (int) round((microtime(true) - $startedAt) * 1000)
                : null,
            'ip' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);
    }
}
