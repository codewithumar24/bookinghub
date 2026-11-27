<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserTyping;
use App\Models\Business;
use App\Models\Conversation;
use App\Models\Message;
use App\Notifications\NewMessage;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /** List conversations for the current user (customer or business side). */
    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = TenantContext::withoutScope(function () use ($user) {
            $query = Conversation::query()->with(['business', 'customer'])
                ->withCount(['messages as unread' => fn ($q) => $q->whereNull('read_at')->where('sender_id', '!=', $user->id)])
                ->latest('last_message_at');

            if ($user->isCustomer()) {
                $query->where('customer_id', $user->id);
            } else {
                $businessIds = $user->ownedBusinesses()->pluck('id')
                    ->merge($user->staffBusinesses()->pluck('businesses.id'));
                $query->whereIn('business_id', $businessIds);
            }

            return $query->get();
        });

        return view('chat.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($request, $conversation);

        $conversation->load(['business', 'customer']);
        $messages = $conversation->messages()->with('sender:id,name,avatar')->orderBy('created_at')->get();

        // Mark the other party's messages as read.
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', compact('conversation', 'messages'));
    }

    /** Customer starts / opens a conversation with a business. */
    public function startWithBusiness(Request $request, Business $business)
    {
        $user = $request->user();

        $conversation = TenantContext::withoutScope(fn () => Conversation::firstOrCreate(
            ['business_id' => $business->id, 'customer_id' => $user->id],
            ['last_message_at' => now()]
        ));

        return redirect()->route('chat.show', $conversation);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($request, $conversation);

        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);

        $message = TenantContext::withoutScope(function () use ($conversation, $request, $data) {
            $message = $conversation->messages()->create([
                'sender_id' => $request->user()->id,
                'body' => $data['body'],
            ]);
            $conversation->update(['last_message_at' => now()]);

            return $message;
        });

        broadcast(new MessageSent($message))->toOthers();

        // Notify the recipient (bell + broadcast) via queue.
        $recipient = $request->user()->id === $conversation->customer_id
            ? $conversation->business->owner
            : $conversation->customer;
        $recipient?->notify(new NewMessage($message));

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'id' => $message->id]);
        }

        return back();
    }

    public function typing(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($request, $conversation);

        broadcast(new UserTyping($conversation->id, $request->user()->id, $request->user()->name))->toOthers();

        return response()->noContent();
    }

    protected function authorizeConversation(Request $request, Conversation $conversation): void
    {
        $user = $request->user();

        $allowed = $user->id === $conversation->customer_id
            || TenantContext::withoutScope(fn () => $conversation->business->owner_id === $user->id
                || $conversation->business->staff()->whereKey($user->id)->exists());

        abort_unless($allowed, 403);
    }
}
