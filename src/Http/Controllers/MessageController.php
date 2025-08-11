<?php

namespace Iaa\Chat\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Iaa\Chat\Models\Conversation;
use Iaa\Chat\Models\Message;

class MessageController extends Controller
{
    public function index(Conversation $conversation, Request $request)
    {
        $this->authorizeView($conversation, $request->user());
        $messages = $conversation->messages()
            ->with('user')
            ->latest('id')
            ->paginate(50);

        return response()->json($messages);
    }

    public function store(Conversation $conversation, Request $request)
    {
        $this->authorizeView($conversation, $request->user());

        $data = $request->validate([
            'body' => ['required', 'string'],
            'type' => ['sometimes', 'string', 'max:50'],
            'meta' => ['sometimes', 'array'],
        ]);

        $message = new Message([
            'body' => $data['body'],
            'type' => $data['type'] ?? 'text',
            'meta' => $data['meta'] ?? null,
        ]);
        $message->user()->associate($request->user());
        $conversation->messages()->save($message);

        $conversation->touch();

        return response()->json($message->load('user'), 201);
    }

    protected function authorizeView(Conversation $conversation, $user): void
    {
        abort_unless($conversation->participants()->whereKey($user->getKey())->exists(), 403);
    }
}


