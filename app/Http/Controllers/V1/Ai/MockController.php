<?php

namespace App\Http\Controllers\V1\Ai;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Ai\AskAiMockRequest;
use App\Services\V1\Ai\AiService;
use App\Services\V1\Ai\MockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MockController extends Controller
{
    public function __construct(private MockService $mockService){}
    public function askMessage(AskAiMockRequest $request)
    {
        $payload = $request->all();

        Log::info('askMessage', $payload);

        $response = $this->mockService->askMessage($payload);

        Log::info('askMessage response', $response);

        return response()->success($response);
    }
}
