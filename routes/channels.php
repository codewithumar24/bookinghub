<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

// Private conversation channel — only the customer or a member of the owning
// business may listen. This is the authorization gate for real-time chat.
Broadcast::channel('conversation.{conversationId}', function ($user, int $conversationId) {
    $conversation = Conversation::withoutGlobalScopes()->find($conversationId);

    if (! $conversation) {
        return false;
    }

    if ($user->id === $conversation->customer_id) {
        return ['id' => $user->id, 'name' => $user->name];
    }

    $belongsToBusiness = $conversation->business->owner_id === $user->id
        || $conversation->business->staff()->whereKey($user->id)->exists();

    return $belongsToBusiness ? ['id' => $user->id, 'name' => $user->name] : false;
});

// Per-user private channel for notifications (bell icon live updates).
Broadcast::channel('App.Models.User.{id}', fn ($user, int $id) => (int) $user->id === $id);
