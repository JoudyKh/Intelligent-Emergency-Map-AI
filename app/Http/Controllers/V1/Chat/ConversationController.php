<?php

namespace App\Http\Controllers\V1\Chat;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\Chat\ConversationResoruceCollection;
use App\Services\V1\Chat\ConversationService;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct(private ConversationService $conversationService)
    {
    }

    public function index()
    {
        $user = auth('sanctum')->user();

        $conversations = $this->conversationService->getConversations($user);

        return response()->success([
            'conversations' => ConversationResoruceCollection::make($conversations),
        ]);
    }
}
