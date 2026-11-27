@extends('layouts.dashboard')
@section('heading', 'Messages')
@section('content')
  @if ($conversations->isEmpty())
    <x-empty-state title="No conversations yet">
      @if(auth()->user()->isCustomer()) Message a business from their page to start chatting. @else When a client messages you, it'll show up here. @endif
    </x-empty-state>
  @else
    <div class="overflow-hidden rounded-xl2 border border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised">
      @foreach ($conversations as $c)
        <a href="{{ route('chat.show', $c) }}" class="flex items-center gap-4 border-b border-ink/5 px-5 py-4 transition last:border-0 hover:bg-ink/5 dark:border-paper/5 dark:hover:bg-paper/5">
          <img src="{{ auth()->user()->isCustomer() ? route('avatar.initials', ['name' => $c->business->name]) : $c->customer->avatarUrl() }}" class="h-11 w-11 rounded-full" alt="">
          <div class="min-w-0 flex-1">
            <p class="font-medium text-ink dark:text-paper">{{ auth()->user()->isCustomer() ? $c->business->name : $c->customer->name }}</p>
            <p class="truncate text-sm text-ink-faint">{{ $c->last_message_at?->diffForHumans() ?? 'New conversation' }}</p>
          </div>
          @if ($c->unread > 0)<span class="grid h-5 min-w-5 place-items-center rounded-full bg-iris px-1.5 text-xs font-bold text-white">{{ $c->unread }}</span>@endif
        </a>
      @endforeach
    </div>
  @endif
@endsection
