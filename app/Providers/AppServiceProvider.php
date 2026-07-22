<?php

namespace App\Providers;

use Anthropic\Client as AnthropicClient;
use App\Services\Ai\AnthropicCommentAnalyzer;
use App\Services\Ai\CommentAnalyzer;
use App\Services\Ai\GroqCommentAnalyzer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AnthropicClient::class, function () {
            return new AnthropicClient(
                apiKey: (string) config('services.anthropic.key'),
            );
        });

        // Переключаемый AI-провайдер: AI_PROVIDER=anthropic|groq (.env)
        $this->app->bind(CommentAnalyzer::class, function ($app) {
            $provider = (string) config('services.ai.provider');

            return match ($provider) {
                'anthropic' => $app->make(AnthropicCommentAnalyzer::class),
                'groq' => $app->make(GroqCommentAnalyzer::class),
                default => throw new InvalidArgumentException(
                    "Unknown AI provider [{$provider}]. Supported: anthropic, groq.",
                ),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinutes(
                config('contact.rate_limit.decay_minutes'),
                config('contact.rate_limit.max_attempts'),
            )->by($request->ip());
        });
    }
}
