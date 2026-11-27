@extends('layouts.dashboard')
@section('heading', 'My schedule')
@section('subheading', 'Your appointments this week.')
@section('content')
  <div class="mb-6">
    <h2 class="mb-3 font-display text-lg font-semibold text-ink dark:text-paper">Today</h2>
    @forelse ($today as $b)
      <div class="mb-3 flex items-center justify-between rounded-xl2 border border-ink/10 bg-paper-raised p-4 dark:border-paper/10 dark:bg-night-raised">
        <div class="flex items-center gap-4">
          <div class="w-16 text-right font-mono text-sm font-semibold text-iris tabnum">{{ $b->starts_at->timezone($b->business->timezone)->format('g:i A') }}</div>
          <div><p class="font-medium text-ink dark:text-paper">{{ $b->service->name }}</p><p class="text-sm text-ink-faint">{{ $b->customerName() }}</p></div>
        </div>
        @if (in_array($b->status, ['confirmed','pending']))
          <form method="POST" action="{{ route('staff.bookings.complete', $b) }}" class="flex gap-1">@csrf @method('PATCH')
            <button name="status" value="completed" class="rounded-lg bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">Done</button>
            <button name="status" value="no_show" class="rounded-lg bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 dark:bg-red-500/15 dark:text-red-300">No-show</button>
          </form>
        @else
          <x-badge :color="$b->status === 'completed' ? 'green' : 'red'">{{ ucfirst(str_replace('_',' ',$b->status)) }}</x-badge>
        @endif
      </div>
    @empty
      <p class="text-sm text-ink-faint">Nothing scheduled today.</p>
    @endforelse
  </div>

  <h2 class="mb-3 font-display text-lg font-semibold text-ink dark:text-paper">This week</h2>
  <div class="grid gap-4 md:grid-cols-2">
    @forelse ($week as $day => $items)
      <x-card>
        <p class="font-display font-semibold text-ink dark:text-paper">{{ $day }}</p>
        <div class="mt-2 space-y-1.5">
          @foreach ($items as $b)
            <p class="flex justify-between text-sm"><span class="text-ink-soft dark:text-paper/70">{{ $b->service->name }}</span><span class="font-mono text-ink-faint tabnum">{{ $b->starts_at->timezone($b->business->timezone)->format('g:i A') }}</span></p>
          @endforeach
        </div>
      </x-card>
    @empty
      <p class="text-sm text-ink-faint">No appointments this week yet.</p>
    @endforelse
  </div>
@endsection
