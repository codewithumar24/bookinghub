@extends('layouts.app')
@section('title', $business->name.' — book online')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($business->description), 150))

@section('content')
@php $brand = $business->brandColor(); @endphp

{{-- Cover --}}
<section class="relative">
  <div class="h-52 md:h-64" style="background:linear-gradient(135deg, {{ $brand }}, {{ $brand }}aa)"></div>
  <div class="mx-auto max-w-6xl px-5">
    <div class="-mt-16 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div class="flex items-end gap-4">
        <div class="grid h-24 w-24 shrink-0 place-items-center rounded-2xl border-4 border-paper bg-paper-raised shadow-lift dark:border-night dark:bg-night-raised">
          <span class="font-display text-3xl font-bold" style="color: {{ $brand }}">{{ strtoupper(substr($business->name, 0, 1)) }}</span>
        </div>
        <div class="pb-1">
          <h1 class="font-display text-3xl font-semibold text-ink dark:text-paper">{{ $business->name }}</h1>
          <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-faint">
            <span>{{ $business->category?->name }}</span>
            @if ($business->city)<span>· {{ $business->city }}</span>@endif
            @if ($reviewsCount > 0)<span>·</span><x-stars :rating="$rating" :count="$reviewsCount" />@endif
          </p>
        </div>
      </div>
      @auth
        @if (auth()->user()->isCustomer())
          <form method="POST" action="{{ route('chat.start', $business) }}">@csrf
            <x-button type="submit" variant="outline">
              <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8m-8-4h8m-4 8H7l-3 3V6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2z"/></svg>
              Message
            </x-button>
          </form>
        @endif
      @endauth
    </div>
  </div>
</section>

<div class="mx-auto grid max-w-6xl gap-8 px-5 py-10 lg:grid-cols-[1.6fr_1fr]">
  {{-- Left: about + services --}}
  <div>
    @if ($business->description)
      <p class="text-lg leading-relaxed text-ink-soft dark:text-paper/70">{{ $business->description }}</p>
    @endif

    <h2 class="mt-10 font-display text-2xl font-semibold text-ink dark:text-paper">Services</h2>
    <div class="mt-4 space-y-3">
      @forelse ($business->services as $service)
        <div class="ticket-notch flex items-center justify-between gap-4 rounded-xl2 border border-ink/10 bg-paper-raised p-5 dark:border-paper/10 dark:bg-night-raised">
          <div class="min-w-0">
            <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">{{ $service->name }}</h3>
            @if ($service->description)<p class="mt-0.5 truncate text-sm text-ink-faint">{{ $service->description }}</p>@endif
            <div class="mt-2 flex items-center gap-3 text-sm">
              <span class="inline-flex items-center gap-1 text-ink-soft dark:text-paper/70"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>{{ $service->duration_min }} min</span>
              <span class="font-semibold text-ink tabnum dark:text-paper">{{ $service->priceFormatted() }}</span>
            </div>
          </div>
          <x-button href="{{ route('booking.create', ['business' => $business, 'service' => $service]) }}" variant="primary" size="sm">Book</x-button>
        </div>
      @empty
        <x-empty-state title="No services listed yet">This business is still setting up. Check back soon.</x-empty-state>
      @endforelse
    </div>

    {{-- Reviews --}}
    @if ($reviews->isNotEmpty())
      <h2 class="mt-12 font-display text-2xl font-semibold text-ink dark:text-paper">What clients say</h2>
      <div class="mt-4 grid gap-4 sm:grid-cols-2">
        @foreach ($reviews as $review)
          <div class="rounded-xl2 border border-ink/10 bg-paper-raised p-5 dark:border-paper/10 dark:bg-night-raised">
            <x-stars :rating="$review->rating" />
            <p class="mt-3 text-sm leading-relaxed text-ink-soft dark:text-paper/70">{{ $review->body }}</p>
            <div class="mt-4 flex items-center gap-2.5">
              <img src="{{ $review->customer?->avatarUrl() ?? route('avatar.initials', ['name' => 'Guest']) }}" class="h-8 w-8 rounded-full" alt="">
              <span class="text-sm font-medium text-ink dark:text-paper">{{ $review->customer?->name ?? 'Verified client' }}</span>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Right: staff + info --}}
  <aside class="space-y-6">
    <div class="rounded-xl2 border border-ink/10 bg-paper-raised p-6 dark:border-paper/10 dark:bg-night-raised">
      <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">The team</h3>
      <div class="mt-4 space-y-3">
        @forelse ($business->staff as $member)
          <div class="flex items-center gap-3">
            <img src="{{ $member->avatarUrl() }}" class="h-10 w-10 rounded-full" alt="">
            <div><p class="text-sm font-semibold text-ink dark:text-paper">{{ $member->name }}</p><p class="text-xs text-ink-faint">Specialist</p></div>
          </div>
        @empty
          <p class="text-sm text-ink-faint">Bookings handled by the owner.</p>
        @endforelse
      </div>
    </div>

    @if ($business->address)
      <div class="rounded-xl2 border border-ink/10 bg-paper-raised p-6 dark:border-paper/10 dark:bg-night-raised">
        <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">Find us</h3>
        <p class="mt-2 text-sm text-ink-soft dark:text-paper/70">{{ $business->address }}</p>
        <p class="mt-1 text-xs text-ink-faint">Timezone: {{ $business->timezone }}</p>
      </div>
    @endif
  </aside>
</div>
@endsection
