<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Файловое хранилище обращений: JSON Lines (одна запись — одна строка).
 * Формат выбран ради атомарных дозаписей (flock + append) без чтения всего файла.
 */
class ContactRepository
{
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed> сохранённая запись (с id и created_at)
     */
    public function save(array $data): array
    {
        $record = [
            'id' => (string) Str::uuid(),
            'created_at' => now()->toIso8601String(),
            ...$data,
        ];

        $path = Storage::disk('local')->path(config('contact.storage.submissions_file'));
        $dir = dirname($path);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $path,
            json_encode($record, JSON_UNESCAPED_UNICODE).PHP_EOL,
            FILE_APPEND | LOCK_EX,
        );

        return $record;
    }
}
