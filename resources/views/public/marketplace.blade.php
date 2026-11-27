@extends('layouts.app')
@section('title', 'Marketplace — find & book local businesses')

@section('content')
<section class="border-b border-ink/10 bg-paper-sunk dark:border-paper/10 dark:bg-night-raised">
  <div class="mx-auto max-w-7xl px-5 py-12">
    <h1 class="font-display text-4xl font-semibold text-ink sm:text-5xl dark:text-paper">Find your next appointment.</h1>
    <p class="mt-2 text-ink-soft dark:text-paper/70">Browse businesses taking bookings right now.</p>

    <form method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row">
      <div class="relative flex-1">
        <svg class="absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-faint" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="m21 21-4.3-4.3M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
        <input name="q" value="{{ request('q') }}" placeholder="Search salons, clinics, gyms…"
               class="w-full rounded-lg border-ink/15 bg-paper-raised py-3 pl-11 pr-4 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
      </div>
      <x-button type="submit" variant="ink" size="lg">Search</x-button>
    </form>

    <div class="mt-4 flex flex-wrap gap-2">
      <a href="{{ route('marketplace') }}" class="rounded-full px-3 py-1.5 text-sm font-medium {{ !request('category') ? 'bg-iris text-white' : 'bg-paper-raised text-ink-soft hover:bg-ink/5 dark:bg-night dark:text-paper/70' }}">All</a>
      @foreach ($categories as $cat)
        <a href="{{ route('marketplace', ['category' => $cat->slug, 'q' => request('q')]) }}"
           class="rounded-full px-3 py-1.5 text-sm font-medium {{ request('category') === $cat->slug ? 'bg-iris text-white' : 'bg-paper-raised text-ink-soft hover:bg-ink/5 dark:bg-night dark:text-paper/70' }}">{{ $cat->name }}</a>
      @endforeach
    </div>
  </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-12">
  @if ($businesses->isEmpty())
    <x-empty-state title="No businesses match your search">Try a different keyword or clear the filters to see everyone.</x-empty-state>
  @else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach ($businesses as $biz)
        <a href="{{ route('business.page', $biz) }}" class="group overflow-hidden rounded-xl2 border border-ink/10 bg-paper-raised transition hover:-translate-y-1 hover:shadow-lift dark:border-paper/10 dark:bg-night-raised">
          <div class="h-32" style="background:linear-gradient(135deg, {{ $biz->brandColor() }}, {{ $biz->brandColor() }}bb)"></div>
          <div class="p-5">
            <div class="flex items-start justify-between gap-2">
              <div>
                <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">{{ $biz->name }}</h3>
                <p class="mt-0.5 text-sm text-ink-faint">{{ $biz->category?->name }} @if($biz->city) · {{ $biz->city }} @endif</p>
              </div>
            </div>
            <div class="mt-3 flex items-center justify-between">
              @if ($biz->reviews_count > 0)
                <x-stars :rating="$biz->reviews_avg_rating ?? 0" :count="$biz->reviews_count" />
              @else
                <span class="text-xs text-ink-faint">New on BookingHub</span>
              @endif
              <span class="text-sm font-semibold text-iris group-hover:underline">Book &rarr;</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
    <div class="mt-10">{{ $businesses->links() }}</div>
  @endif
</section>
@endsection
