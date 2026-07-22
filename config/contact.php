<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Получатель уведомлений (владелец сайта)
    |--------------------------------------------------------------------------
    */
    'owner_email' => env('CONTACT_OWNER_EMAIL', 'owner@example.com'),
    'owner_name' => env('CONTACT_OWNER_NAME', 'Site Owner'),

    /*
    |--------------------------------------------------------------------------
    | Rate limiting для POST /api/contact
    |--------------------------------------------------------------------------
    | Лимиты считаются per-IP и хранятся в файловом кеше (CACHE_STORE=file).
    */
    'rate_limit' => [
        'max_attempts' => (int) env('CONTACT_RATE_LIMIT_MAX', 5),
        'decay_minutes' => (int) env('CONTACT_RATE_LIMIT_DECAY_MINUTES', 1),
    ],

    /*
    |--------------------------------------------------------------------------
    | Файловое хранилище (диск local => storage/app/private)
    |--------------------------------------------------------------------------
    */
    'storage' => [
        'submissions_file' => 'contacts/submissions.jsonl',
        'metrics_file' => 'contacts/metrics.json',
    ],
];
