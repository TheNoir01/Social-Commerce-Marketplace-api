<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Chat\StoreChatRequest;
use App\Models\Chat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request, int $userId): JsonResponse
    {
        $authUser = $request->user();

        $user = \App\Models\User::find($userId);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
                'data' => [],
            ], 404);
        }

        $chats = Chat::with('sender', 'receiver')
            ->where(function ($query) use ($authUser, $userId) {
                $query->where('sender_id', $authUser->id)
                    ->where('receiver_id', $userId)
                    ->orWhere('sender_id', $userId)
                    ->where('receiver_id', $authUser->id);
            })
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        return response()->json([
            'success' => true,
            'message' => 'Chat history retrieved successfully.',
            'data' => $chats,
        ]);
    }

    public function store(StoreChatRequest $request): JsonResponse
    {
        $authUser = $request->user();

        $chat = Chat::create([
            'sender_id' => $authUser->id,
            'receiver_id' => $request->validated('receiver_id'),
            'message' => $request->validated('message'),
        ]);

        $chat->load('sender', 'receiver');

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully.',
            'data' => $chat,
        ], 201);
    }
}
