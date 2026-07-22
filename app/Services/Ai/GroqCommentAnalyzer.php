<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Провайдер Groq: OpenAI-совместимый Chat Completions API с JSON-режимом.
 * Бесплатный тариф — удобен для демонстрации живого AI-анализа.
 */
class GroqCommentAnalyzer extends AbstractCommentAnalyzer
{
    public function analyze(string $name, string $comment): ?array
    {
        if (blank(config('services.groq.key'))) {
            Log::channel('contact')->info('AI analysis skipped: GROQ_API_KEY is not set.');

            return null;
        }

        try {
            $response = Http::baseUrl((string) config('services.groq.base_url'))
                ->withToken((string) config('services.groq.key'))
                ->timeout((int) config('services.groq.timeout'))
                ->retry(2, 500, throw: false)
                ->post('/chat/completions', [
                    'model' => (string) config('services.groq.model'),
                    'temperature' => 0.2,
                    'max_tokens' => 1024,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => $this->systemPrompt()."\n\n".$this->jsonInstructions()],
                        ['role' => 'user', 'content' => $this->userPrompt($name, $comment)],
                    ],
                ]);

            if ($response->failed()) {
                Log::channel('contact')->warning('AI analysis failed (groq API error), continuing without AI.', [
                    'status' => $response->status(),
                    'error' => $response->json('error.message') ?? mb_substr($response->body(), 0, 300),
                ]);

                return null;
            }

            $data = json_decode((string) $response->json('choices.0.message.content'), true);

            if (! is_array($data) || array_diff(['sentiment', 'category', 'summary', 'suggested_reply'], array_keys($data)) !== []) {
                Log::channel('contact')->warning('AI analysis (groq): response is not the expected JSON object.');

                return null;
            }

            return [
                'sentiment' => $this->normalize((string) $data['sentiment'], self::ALLOWED_SENTIMENTS),
                'category' => $this->normalize((string) $data['category'], self::ALLOWED_CATEGORIES),
                'summary' => (string) $data['summary'],
                'suggested_reply' => (string) $data['suggested_reply'],
            ];
        } catch (Throwable $e) {
            Log::channel('contact')->warning('AI analysis failed (groq, unexpected error), continuing without AI.', [
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /**
     * У Groq нет structured output по схеме, поэтому требования к JSON — в промпте
     * (в связке с response_format=json_object).
     */
    private function jsonInstructions(): string
    {
        return 'Отвечай ТОЛЬКО валидным JSON-объектом ровно с такими ключами:'
            ."\n".'{"sentiment": "positive|neutral|negative",'
            ."\n".' "category": "question|job_offer|collaboration|feedback|complaint|spam|other",'
            ."\n".' "summary": "краткое резюме обращения на русском, 1-2 предложения",'
            ."\n".' "suggested_reply": "вежливый черновик ответа на русском, 2-4 предложения, без приветствия и подписи"}';
    }
}
