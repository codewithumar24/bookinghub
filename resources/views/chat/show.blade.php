@extends('layouts.dashboard')
@section('heading', auth()->user()->isCustomer() ? $conversation->business->name : $conversation->customer->name)
@section('content')
  <div x-data="chatRoom({{ $conversation->id }}, {{ auth()->id() }})" x-init="init()" class="mx-auto flex h-[calc(100vh-11rem)] max-w-3xl flex-col overflow-hidden rounded-xl2 border border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised">
    <div class="flex items-center gap-3 border-b border-ink/10 px-5 py-3 dark:border-paper/10">
      <a href="{{ route('chat.index') }}" class="text-ink-faint hover:text-ink dark:hover:text-paper lg:hidden"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15 18l-6-6 6-6"/></svg></a>
      <img src="{{ auth()->user()->isCustomer() ? route('avatar.initials', ['name' => $conversation->business->name]) : $conversation->customer->avatarUrl() }}" class="h-9 w-9 rounded-full" alt="">
      <p class="font-display font-semibold text-ink dark:text-paper">{{ auth()->user()->isCustomer() ? $conversation->business->name : $conversation->customer->name }}</p>
    </div>

    <div id="msgScroll" class="flex-1 space-y-3 overflow-y-auto p-5">
      @foreach ($messages as $m)
        @php $mine = $m->sender_id === auth()->id(); @endphp
        <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
          <div class="max-w-[75%] rounded-2xl px-4 py-2.5 text-sm {{ $mine ? 'bg-iris text-white' : 'bg-paper-sunk text-ink dark:bg-night dark:text-paper' }}">
            <p>{{ $m->body }}</p>
            <p class="mt-1 text-[11px] {{ $mine ? 'text-white/60' : 'text-ink-faint' }}">{{ $m->created_at->format('g:i A') }}</p>
          </div>
        </div>
      @endforeach
      <template x-for="m in liveMessages" :key="m.id">
        <div class="flex" :class="m.mine ? 'justify-end' : 'justify-start'">
          <div class="max-w-[75%] rounded-2xl px-4 py-2.5 text-sm" :class="m.mine ? 'bg-iris text-white' : 'bg-paper-sunk text-ink dark:bg-night dark:text-paper'">
            <p x-text="m.body"></p>
          </div>
        </div>
      </template>
      <div x-show="typing" x-cloak class="flex justify-start">
        <div class="rounded-2xl bg-paper-sunk px-4 py-3 dark:bg-night">
          <div class="flex gap-1"><span class="h-2 w-2 animate-bounce rounded-full bg-ink-faint" style="animation-delay:0ms"></span><span class="h-2 w-2 animate-bounce rounded-full bg-ink-faint" style="animation-delay:150ms"></span><span class="h-2 w-2 animate-bounce rounded-full bg-ink-faint" style="animation-delay:300ms"></span></div>
        </div>
      </div>
    </div>

    <form @submit.prevent="send()" class="flex items-center gap-2 border-t border-ink/10 p-3 dark:border-paper/10">
      <input x-model="draft" @input="sendTyping()" placeholder="Type a message…" class="flex-1 rounded-full border-ink/15 bg-paper px-4 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
      <button type="submit" class="grid h-10 w-10 place-items-center rounded-full bg-iris text-white transition hover:bg-iris-deep disabled:opacity-40" :disabled="!draft.trim()">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
      </button>
    </form>
  </div>
@endsection

@push('scripts')
<script>
  function chatRoom(conversationId, myId) {
    return {
      draft: '', liveMessages: [], typing: false, typingTimer: null,
      sendUrl: `/chat/${conversationId}/send`, typingUrl: `/chat/${conversationId}/typing`,
      scroll() { this.$nextTick(() => { const el = document.getElementById('msgScroll'); el.scrollTop = el.scrollHeight; }); },
      init() {
        this.scroll();
        const tryEcho = setInterval(() => {
          if (window.Echo) {
            clearInterval(tryEcho);
            window.Echo.private('conversation.' + conversationId)
              .listen('.message.sent', (e) => {
                if (e.sender_id === myId) return;
                this.liveMessages.push({ id: e.id, body: e.body, mine: false });
                this.typing = false; this.scroll();
              })
              .listenForWhisper('typing', () => {})
              .listen('.user.typing', (e) => {
                if (e.userId === myId) return;
                this.typing = true; clearTimeout(this._t);
                this._t = setTimeout(() => this.typing = false, 2500);
              });
          }
        }, 400);
      },
      async send() {
        const body = this.draft.trim(); if (!body) return;
        this.draft = '';
        this.liveMessages.push({ id: 'tmp'+Date.now(), body, mine: true }); this.scroll();
        await fetch(this.sendUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: JSON.stringify({ body }) });
      },
      sendTyping() {
        clearTimeout(this.typingTimer);
        this.typingTimer = setTimeout(() => {
          fetch(this.typingUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
        }, 250);
      },
    };
  }
</script>
@endpush
