<?php

namespace Tests\Feature;

use App\Mail\OwnerContactNotification;
use App\Mail\UserContactConfirmation;
use App\Services\Ai\CommentAnalyzer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class ContactApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('contact|127.0.0.1');

        // Изолируем файловое хранилище тестов от рабочих данных
        config([
            'contact.storage.submissions_file' => 'testing/submissions.jsonl',
            'contact.storage.metrics_file' => 'testing/metrics.json',
        ]);

        Storage::disk('local')->deleteDirectory('testing');
    }

    public function test_valid_submission_returns_201_and_sends_two_emails(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/contact', [
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'phone' => '+7 900 123-45-67',
            'comment' => 'Хочу обсудить разработку сайта.',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.emails_sent', true)
            ->assertJsonStructure(['data' => ['id', 'created_at', 'emails_sent', 'ai']]);

        Mail::assertSent(OwnerContactNotification::class, 1);
        Mail::assertSent(UserContactConfirmation::class, 1);

        $this->assertTrue(Storage::disk('local')->exists('testing/submissions.jsonl'));
    }

    public function test_invalid_payload_returns_422_with_details(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'И',
            'email' => 'not-an-email',
            'phone' => 'abc',
            'comment' => 'Hi',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error.code', 'validation_failed')
            ->assertJsonStructure(['error' => ['details' => ['name', 'email', 'phone', 'comment']]]);
    }

    public function test_ai_result_is_included_when_analyzer_succeeds(): void
    {
        Mail::fake();

        $analyzer = Mockery::mock(CommentAnalyzer::class);
        $analyzer->shouldReceive('analyze')->once()->andReturn([
            'sentiment' => 'positive',
            'category' => 'question',
            'summary' => 'Вопрос о разработке сайта.',
            'suggested_reply' => 'Спасибо за обращение, отвечу в ближайшее время.',
        ]);
        $this->app->instance(CommentAnalyzer::class, $analyzer);

        $response = $this->postJson('/api/contact', [
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'phone' => '+79001234567',
            'comment' => 'Сколько стоит разработка интернет-магазина?',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.ai.sentiment', 'positive')
            ->assertJsonPath('data.ai.category', 'question');
    }

    public function test_service_works_when_ai_is_unavailable(): void
    {
        Mail::fake();

        // Ключ не задан — анализатор возвращает null (graceful fallback)
        config([
            'services.ai.provider' => 'anthropic',
            'services.anthropic.key' => null,
        ]);

        $response = $this->postJson('/api/contact', [
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'phone' => '+79001234567',
            'comment' => 'Проверка работы без AI.',
        ]);

        $response->assertStatus(201)->assertJsonPath('data.ai', null);
    }

    public function test_rate_limit_returns_429(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'phone' => '+79001234567',
            'comment' => 'Проверка лимита запросов.',
        ];

        $max = config('contact.rate_limit.max_attempts');

        for ($i = 0; $i < $max; $i++) {
            $this->postJson('/api/contact', $payload)->assertStatus(201);
        }

        $this->postJson('/api/contact', $payload)
            ->assertStatus(429)
            ->assertJsonPath('error.code', 'rate_limited');
    }

    public function test_all_api_requests_including_errors_are_logged(): void
    {
        $logFile = storage_path('logs/testing-api.log');
        @unlink($logFile);
        config(['logging.channels.api' => ['driver' => 'single', 'path' => $logFile, 'level' => 'info']]);

        // Несовпавший маршрут (404) тоже должен попасть в лог
        $this->getJson('/api/nonexistent')->assertStatus(404);
        $this->getJson('/api/health')->assertStatus(200);

        $this->assertFileExists($logFile);
        $contents = file_get_contents($logFile);
        $this->assertStringContainsString('"status":404', $contents);
        $this->assertStringContainsString('"status":200', $contents);

        @unlink($logFile);
    }

    public function test_health_endpoint(): void
    {
        $this->getJson('/api/health')
            ->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonStructure(['checks' => ['storage_writable', 'ai_provider', 'ai_configured', 'mail_mailer']]);
    }

    public function test_metrics_endpoint_counts_submissions(): void
    {
        Mail::fake();

        $this->postJson('/api/contact', [
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'phone' => '+79001234567',
            'comment' => 'Обращение для метрик.',
        ])->assertStatus(201);

        $this->getJson('/api/metrics')
            ->assertStatus(200)
            ->assertJsonPath('data.total_submissions', 1)
            ->assertJsonPath('data.emails_sent', 1);
    }
}
