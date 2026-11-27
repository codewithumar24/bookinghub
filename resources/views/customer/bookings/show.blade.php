@extends('layouts.dashboard')
@section('heading', 'Booking ' . $booking->reference)
@section('content')
  <div class="mx-auto max-w-lg">
    <div class="ticket-notch overflow-hidden rounded-xl2 border-2 border-ink bg-paper-raised shadow-lift dark:border-paper/20 dark:bg-night-raised" style="--notch:#eeebe3">
      <div class="flex items-center justify-between bg-ink px-5 py-3 text-paper dark:bg-paper dark:text-ink">
        <span class="font-display text-sm font-semibold">{{ $booking->business->name }}</span>
        <span class="font-mono text-xs">{{ $booking->reference }}</span>
      </div>
      <div class="p-6">
        <div class="flex items-center justify-between">
          <p class="font-display text-2xl font-semibold text-ink dark:text-paper">{{ $booking->service->name }}</p>
          <x-badge :color="match($booking->status){'confirmed'=>'iris','completed'=>'green','cancelled','no_show'=>'red',default=>'amber'}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</x-badge>
        </div>
        <div class="my-5 border-t border-dashed border-ink/20 dark:border-paper/20"></div>
        <dl class="grid grid-cols-2 gap-y-4 text-sm">
          <div><dt class="text-ink-faint">Date</dt><dd class="font-medium text-ink dark:text-paper">{{ $booking->starts_at->timezone($booking->business->timezone)->format('l, M j Y') }}</dd></div>
          <div><dt class="text-ink-faint">Time</dt><dd class="font-medium tabnum text-ink dark:text-paper">{{ $booking->starts_at->timezone($booking->business->timezone)->format('g:i A') }}</dd></div>
          @if ($booking->staff)<div><dt class="text-ink-faint">Specialist</dt><dd class="font-medium text-ink dark:text-paper">{{ $booking->staff->name }}</dd></div>@endif
          <div><dt class="text-ink-faint">Price</dt><dd class="font-medium text-ink dark:text-paper">{{ $booking->service->priceFormatted() }}</dd></div>
        </dl>
      </div>
    </div>

    @if ($booking->isCancellable())
      <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" class="mt-5" x-data="{ open:false }">
        @csrf
        <button type="button" @click="open=!open" class="text-sm font-medium text-pulse-deep hover:underline">Cancel this booking</button>
        <div x-show="open" x-cloak class="mt-3 space-y-3 rounded-xl border border-ink/10 bg-paper-raised p-4 dark:border-paper/10 dark:bg-night-raised">
          <input name="reason" placeholder="Reason (optional)" class="w-full rounded-lg border-ink/15 bg-paper px-3 py-2 text-sm dark:border-paper/15 dark:bg-night dark:text-paper">
          <div class="flex gap-2"><x-button type="submit" variant="accent" size="sm">Confirm cancellation</x-button><x-button type="button" @click="open=false" variant="ghost" size="sm">Keep it</x-button></div>
        </div>
      </form>
    @endif
  </div>
@endsection
