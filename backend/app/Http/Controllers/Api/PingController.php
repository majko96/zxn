<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PingRequest;
use App\Services\PingService;
use Illuminate\Http\JsonResponse;

class PingController extends Controller
{
    public function __construct(private readonly PingService $pingService)
    {
    }

    public function store(PingRequest $request): JsonResponse
    {
        $this->pingService->storePing($request->toDto());

        return response()->json(['status' => 'ok'])
            ->header('Access-Control-Allow-Origin', '*');
    }
}
