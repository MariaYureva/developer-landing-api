<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;

/**
 * Статистика обращений в JSON-файле. Обновление под эксклюзивной блокировкой,
 * чтобы конкурентные запросы не теряли инкременты.
 */
class MetricsRepository
{
    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $path = $this->path();

        if (! is_file($path)) {
            return $this->defaults();
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? [...$this->defaults(), ...$data] : $this->defaults();
    }

    public function recordSubmission(?string $sentiment, ?string $category, bool $aiAvailable, bool $emailsSent): void
    {
        $this->update(function (array $metrics) use ($sentiment, $category, $aiAvailable, $emailsSent): array {
            $metrics['total_submissions']++;
            $metrics['emails_sent'] += $emailsSent ? 1 : 0;
            $metrics[$aiAvailable ? 'ai_analyzed' : 'ai_unavailable']++;

            if ($sentiment !== null) {
                $metrics['by_sentiment'][$sentiment] = ($metrics['by_sentiment'][$sentiment] ?? 0) + 1;
            }

            if ($category !== null) {
                $metrics['by_category'][$category] = ($metrics['by_category'][$category] ?? 0) + 1;
            }

            $metrics['last_submission_at'] = now()->toIso8601String();

            return $metrics;
        });
    }

    /**
     * @param callable(array<string, mixed>): array<string, mixed> $callback
     */
    private function update(callable $callback): void
    {
        $path = $this->path();
        $dir = dirname($path);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $handle = fopen($path, 'c+');

        if ($handle === false) {
            return;
        }

        try {
            flock($handle, LOCK_EX);

            $raw = stream_get_contents($handle);
            $current = json_decode((string) $raw, true);
            $metrics = is_array($current) ? [...$this->defaults(), ...$current] : $this->defaults();

            $metrics = $callback($metrics);

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, json_encode($metrics, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function path(): string
    {
        return Storage::disk('local')->path(config('contact.storage.metrics_file'));
    }

    /**
     * @return array<string, mixed>
     */
    private function defaults(): array
    {
        return [
            'total_submissions' => 0,
            'emails_sent' => 0,
            'ai_analyzed' => 0,
            'ai_unavailable' => 0,
            'by_sentiment' => [],
            'by_category' => [],
            'last_submission_at' => null,
        ];
    }
}
