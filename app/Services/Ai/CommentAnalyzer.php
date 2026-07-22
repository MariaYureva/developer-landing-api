<?php

namespace App\Services\Ai;

/**
 * Контракт AI-анализа обращения. Реализация выбирается через AI_PROVIDER (.env),
 * биндинг — в AppServiceProvider.
 */
interface CommentAnalyzer
{
    /**
     * Анализирует комментарий: тональность, категория, резюме, черновик ответа.
     *
     * Graceful fallback: при любой ошибке (нет ключа, сеть, rate limit,
     * невалидный ответ) возвращает null — сервис продолжает работать без AI.
     *
     * @return array{sentiment: string, category: string, summary: string, suggested_reply: string}|null
     */
    public function analyze(string $name, string $comment): ?array;
}
