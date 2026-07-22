<?php

namespace Tests\Feature;

use App\Services\Ai\AnthropicCommentAnalyzer;
use App\Services\Ai\CommentAnalyzer;
use App\Services\Ai\GroqCommentAnalyzer;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Tests\TestCase;

class AiProviderTest extends TestCase
{
    public function test_container_resolves_anthropic_analyzer_by_default(): void
    {
        config(['services.ai.provider' => 'anthropic']);

        $this->assertInstanceOf(AnthropicCommentAnalyzer::class, $this->app->make(CommentAnalyzer::class));
    }

    public function test_container_resolves_groq_analyzer_when_configured(): void
    {
        config(['services.ai.provider' => 'groq']);

        $this->assertInstanceOf(GroqCommentAnalyzer::class, $this->app->make(CommentAnalyzer::class));
    }

    public function test_unknown_provider_fails_fast(): void
    {
        config(['services.ai.provider' => 'gpt5000']);

        $this->expectException(InvalidArgumentException::class);

        $this->app->make(CommentAnalyzer::class);
    }

    public function test_groq_analyzer_parses_successful_response(): void
    {
        config(['services.groq.key' => 'test-key']);

        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'sentiment' => 'Positive',
                            'category' => 'question',
                            'summary' => 'Вопрос о разработке сайта.',
                            'suggested_reply' => 'Спасибо за обращение!',
                        ]),
                    ],
                ]],
            ]),
        ]);

        $result = (new GroqCommentAnalyzer)->analyze('Иван', 'Сколько стоит сайт?');

        $this->assertSame('positive', $result['sentiment']); // нормализация регистра
        $this->assertSame('question', $result['category']);
        $this->assertSame('Вопрос о разработке сайта.', $result['summary']);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/chat/completions')
                && $request->hasHeader('Authorization', 'Bearer test-key')
                && $request['response_format'] === ['type' => 'json_object'];
        });
    }

    public function test_groq_analyzer_returns_null_on_api_error(): void
    {
        config(['services.groq.key' => 'test-key']);

        Http::fake([
            'api.groq.com/*' => Http::response(['error' => ['message' => 'rate limit']], 429),
        ]);

        $this->assertNull((new GroqCommentAnalyzer)->analyze('Иван', 'Комментарий'));
    }

    public function test_groq_analyzer_returns_null_on_malformed_json(): void
    {
        config(['services.groq.key' => 'test-key']);

        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'это не JSON']]],
            ]),
        ]);

        $this->assertNull((new GroqCommentAnalyzer)->analyze('Иван', 'Комментарий'));
    }

    public function test_groq_analyzer_skips_without_key(): void
    {
        config(['services.groq.key' => null]);

        Http::fake();

        $this->assertNull((new GroqCommentAnalyzer)->analyze('Иван', 'Комментарий'));

        Http::assertNothingSent();
    }
}
