<?php

namespace App\Services;

use App\Mail\OwnerContactNotification;
use App\Mail\UserContactConfirmation;
use App\Repositories\ContactRepository;
use App\Repositories\MetricsRepository;
use App\Services\Ai\CommentAnalyzer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Полный цикл обработки обращения:
 * валидация (FormRequest) -> AI-анализ -> сохранение -> email-уведомления -> метрики.
 */
class ContactService
{
    public function __construct(
        private readonly CommentAnalyzer $analyzer,
        private readonly ContactRepository $contacts,
        private readonly MetricsRepository $metrics,
    ) {}

    /**
     * @param array{name: string, email: string, phone: string, comment: string} $data
     * @return array<string, mixed>
     */
    public function handle(array $data): array
    {
        $ai = $this->analyzer->analyze($data['name'], $data['comment']);

        $record = $this->contacts->save([
            ...$data,
            'ai' => $ai,
        ]);

        $emailsSent = $this->sendEmails($record, $ai);

        $this->metrics->recordSubmission(
            sentiment: $ai['sentiment'] ?? null,
            category: $ai['category'] ?? null,
            aiAvailable: $ai !== null,
            emailsSent: $emailsSent,
        );

        Log::channel('contact')->info('Contact submission processed.', [
            'id' => $record['id'],
            'email' => $record['email'],
            'sentiment' => $ai['sentiment'] ?? null,
            'category' => $ai['category'] ?? null,
            'ai_available' => $ai !== null,
            'emails_sent' => $emailsSent,
        ]);

        return [
            'id' => $record['id'],
            'created_at' => $record['created_at'],
            'emails_sent' => $emailsSent,
            'ai' => $ai === null ? null : [
                'sentiment' => $ai['sentiment'],
                'category' => $ai['category'],
                'summary' => $ai['summary'],
            ],
        ];
    }

    /**
     * Отправка письма владельцу и копии пользователю.
     * Сбой почты не роняет запрос: обращение уже сохранено, ошибка логируется.
     *
     * @param array<string, mixed> $record
     * @param array<string, mixed>|null $ai
     */
    private function sendEmails(array $record, ?array $ai): bool
    {
        try {
            Mail::to(config('contact.owner_email'))
                ->send(new OwnerContactNotification($record, $ai));

            Mail::to($record['email'])
                ->send(new UserContactConfirmation($record, $ai));

            return true;
        } catch (Throwable $e) {
            Log::channel('contact')->error('Failed to send contact emails.', [
                'id' => $record['id'],
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
