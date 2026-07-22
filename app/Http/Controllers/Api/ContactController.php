<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $service,
    ) {}

    public function store(StoreContactRequest $request): JsonResponse
    {
        $result = $this->service->handle($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Обращение принято. Подтверждение отправлено на вашу почту.',
            'data' => $result,
        ], 201);
    }
}
