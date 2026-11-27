@extends('layouts.dashboard')
@section('heading', 'Welcome back, ' . str(auth()->user()->name)->before(' '))
@section('subheading', 'Here\'s what\'s coming up.')
@section('content')
  <div class="grid gap-4 sm:grid-cols-3">
    <x-stat label="Upcoming" :value="$stats['upcoming']" hint="Confirmed bookings" />
    <x-stat label="Completed" :value="$stats['completed']" hint="All time" />
    <x-stat label="Explore" value="→" hint="Find a new business" />
  </div>

  <div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div>
      <h2 class="mb-3 font-display text-lg font-semibold text-ink dark:text-paper">Upcoming</h2>
      @forelse ($upcoming as $b)
        <a href="{{ route('customer.bookings.show', $b) }}" class="mb-3 block rounded-xl2 border border-ink/10 bg-paper-raised p-4 transition hover:shadow-lift dark:border-paper/10 dark:bg-night-raised">
          <div class="flex items-center justify-between">
            <div>
              <p class="font-display font-semibold text-ink dark:text-paper">{{ $b->service->name }}</p>
              <p class="text-sm text-ink-faint">{{ $b->business->name }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-semibold text-ink tabnum dark:text-paper">{{ $b->starts_at->timezone($b->business->timezone)->format('M j') }}</p>
              <p class="text-xs text-ink-faint tabnum">{{ $b->starts_at->timezone($b->business->timezone)->format('g:i A') }}</p>
            </div>
          </div>
        </a>
      @empty
        <x-empty-state title="No upcoming bookings">Ready for your next appointment? <a href="{{ route('marketplace') }}" class="font-semibold text-iris">Browse businesses</a>.</x-empty-state>
      @endforelse
    </div>
    <div>
      <h2 class="mb-3 font-display text-lg font-semibold text-ink dark:text-paper">Recent</h2>
      @forelse ($past as $b)
        <div class="mb-3 flex items-center justify-between rounded-xl2 border border-ink/10 bg-paper-raised p-4 dark:border-paper/10 dark:bg-night-raised">
          <div>
            <p class="font-medium text-ink dark:text-paper">{{ $b->service->name }}</p>
            <p class="text-sm text-ink-faint">{{ $b->business->name }} · {{ $b->starts_at->format('M j') }}</p>
          </div>
          <x-badge :color="$b->status === 'completed' ? 'green' : 'red'">{{ ucfirst(str_replace('_',' ',$b->status)) }}</x-badge>
        </div>
      @empty
        <p class="text-sm text-ink-faint">Nothing yet.</p>
      @endforelse
    </div>
  </div>
@endsection
