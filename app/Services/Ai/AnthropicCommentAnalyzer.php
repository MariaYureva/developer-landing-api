<?php

namespace App\Services\Ai;

use Anthropic\Client as AnthropicClient;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\RequestOptions;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Провайдер Anthropic API (Claude): официальный SDK,
 * структурированный вывод по JSON Schema (класс CommentInsights).
 */
class AnthropicCommentAnalyzer extends AbstractCommentAnalyzer
{
    public function __construct(
        private readonly AnthropicClient $client,
    ) {}

    public function analyze(string $name, string $comment): ?array
    {
        if (blank(config('services.anthropic.key'))) {
            Log::channel('contact')->info('AI analysis skipped: ANTHROPIC_API_KEY is not set.');

            return null;
        }

        try {
            $message = $this->client->messages->create(
                maxTokens: 1024,
                model: (string) config('services.anthropic.model'),
                system: $this->systemPrompt(),
                messages: [[
                    'role' => 'user',
                    'content' => $this->userPrompt($name, $comment),
                ]],
                outputConfig: ['format' => CommentInsights::class],
                requestOptions: RequestOptions::with(
                    timeout: (float) config('services.anthropic.timeout'),
                    maxRetries: 1,
                ),
            );

            $insights = $message->parsedOutput();

            if (! $insights instanceof CommentInsights) {
                Log::channel('contact')->warning('AI analysis (anthropic): unexpected structured output.', [
                    'stop_reason' => $message->stopReason ?? null,
                ]);

                return null;
            }

            return [
                'sentiment' => $this->normalize($insights->sentiment, self::ALLOWED_SENTIMENTS),
                'category' => $this->normalize($insights->category, self::ALLOWED_CATEGORIES),
                'summary' => $insights->summary,
                'suggested_reply' => $insights->suggestedReply,
            ];
        } catch (AnthropicException $e) {
            Log::channel('contact')->warning('AI analysis failed (anthropic API error), continuing without AI.', [
                'error' => $e->getMessage(),
            ]);
        } catch (Throwable $e) {
            Log::channel('contact')->warning('AI analysis failed (anthropic, unexpected error), continuing without AI.', [
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }
}
