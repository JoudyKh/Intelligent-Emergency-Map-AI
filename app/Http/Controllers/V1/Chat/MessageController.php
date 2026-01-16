<?php

namespace App\Http\Controllers\V1\Chat;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Chat\GetMessagesRequest;
use App\Http\Requests\V1\Chat\StoreMessageRequest;
use App\Models\Conversation;
use App\Http\Resources\V1\Chat\ConversationResoruce;
use App\Http\Resources\V1\Chat\MessageResource;
use App\Http\Resources\V1\Chat\MessageResourceCollection;
use App\Services\V1\Chat\MessageService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(private MessageService $messageService)
    {
    }

    public function index(GetMessagesRequest $request , Conversation $conversation)
    {
        $this->messageService->createOrFirstParticipantIfAllowed($conversation, $request->user);

        $messages = $this->messageService->getMessages($conversation);

        $conversation->loadMissing(['topic' => function($topic){
            $topic->withLatestState()->with('initiator','latestStatus');
        },'participants.sender']);

        return response()->success([
            'messages' => MessageResourceCollection::make($messages),
            'conversation' => ConversationResoruce::make($conversation),
        ]);
    }

    public function store(StoreMessageRequest $request,int|string $conversationIdOrNew)
    {
        $user = auth('sanctum')->user();

        $message = $this->messageService->createMessage($request->validated(), $conversationIdOrNew,$user);

        return response()->success([
            'message' => MessageResource::make($message),
        ]);
    }
}
