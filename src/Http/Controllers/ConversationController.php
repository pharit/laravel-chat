<?php

namespace Iaa\Chat\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Iaa\Chat\Models\Conversation;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $conversations = Conversation::query()
            ->whereHas('participants', fn ($q) => $q->whereKey($user->getKey()))
            ->withCount('messages')
            ->latest('updated_at')
            ->paginate(20);

        return response()->json($conversations);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'is_group' => ['sometimes', 'boolean'],
            'participant_ids' => ['required', 'array', 'min:1'],
            'participant_ids.*' => ['integer'],
        ]);

        $conversation = Conversation::create([
            'name' => $data['name'] ?? null,
            'is_group' => (bool)($data['is_group'] ?? false),
        ]);

        $participantIds = array_unique(array_merge($data['participant_ids'], [$request->user()->getKey()]));

        $conversation->participants()->syncWithPivotValues($participantIds, [
            'joined_at' => now(),
            'role' => null,
        ]);

        return response()->json($conversation->fresh('participants'), 201);
    }

    public function show(Conversation $conversation, Request $request)
    {
        $this->authorizeView($conversation, $request->user());
        return response()->json($conversation->load(['participants', 'messages' => fn ($q) => $q->latest('id')->limit(50)->with('user')]));
    }

    public function addParticipant(Conversation $conversation, Request $request)
    {
        $this->authorizeManage($conversation, $request->user());

        $data = $request->validate([
            'user_id' => ['required', 'integer'],
            'role' => ['nullable', 'string', 'max:50'],
        ]);

        $conversation->participants()->syncWithoutDetaching([
            $data['user_id'] => [
                'role' => $data['role'] ?? null,
                'joined_at' => now(),
            ],
        ]);

        return response()->json($conversation->load('participants'));
    }

    public function removeParticipant(Conversation $conversation, $userId, Request $request)
    {
        $this->authorizeManage($conversation, $request->user());

        $conversation->participants()->detach($userId);
        return response()->json(status: 204);
    }

    protected function authorizeView(Conversation $conversation, $user): void
    {
        abort_unless($conversation->participants()->whereKey($user->getKey())->exists(), 403);
    }

    protected function authorizeManage(Conversation $conversation, $user): void
    {
        $isParticipant = $conversation->participants()->whereKey($user->getKey())->exists();
        abort_unless($isParticipant, 403);
    }
}


