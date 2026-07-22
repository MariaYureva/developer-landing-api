<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $storageWritable = is_writable(Storage::disk('local')->path(''));
        $aiProvider = (string) config('services.ai.provider');

        return response()->json([
            'status' => $storageWritable ? 'ok' : 'degraded',
            'time' => now()->toIso8601String(),
            'version' => config('app.version', '1.0.0'),
            'checks' => [
                'storage_writable' => $storageWritable,
                'ai_provider' => $aiProvider,
                'ai_configured' => filled(config("services.{$aiProvider}.key")),
                'mail_mailer' => config('mail.default'),
            ],
        ], $storageWritable ? 200 : 503);
    }
}
