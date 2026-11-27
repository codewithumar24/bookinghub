@extends('layouts.app')
@section('title', 'Pricing — BookingHub')

@section('content')
<section class="mx-auto max-w-7xl px-5 py-16 lg:py-20">
  <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
    <span class="font-mono text-xs font-semibold uppercase tracking-widest text-iris">Pricing</span>
    <h1 class="mt-3 font-display text-5xl font-semibold text-ink dark:text-paper">Simple plans that grow with you.</h1>
    <p class="mt-4 text-lg text-ink-soft dark:text-paper/70">Start free. Upgrade when your calendar fills up. No setup fees, cancel anytime.</p>
  </div>

  <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
    @foreach ($plans as $plan)
      @php $highlight = $plan->slug === 'pro'; @endphp
      <div class="relative flex flex-col rounded-xl2 border p-6 {{ $highlight ? 'border-2 border-iris bg-paper-raised shadow-lift lg:-my-3 lg:py-9 dark:bg-night-raised' : 'border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised' }}"
           data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
        @if ($highlight)
          <span class="absolute -top-3 left-6 rounded-full bg-iris px-3 py-1 text-xs font-bold text-white">Most popular</span>
        @endif
        <h3 class="font-display text-xl font-semibold text-ink dark:text-paper">{{ $plan->name }}</h3>
        <div class="mt-3 flex items-baseline gap-1">
          <span class="font-display text-4xl font-semibold text-ink tabnum dark:text-paper">{{ $plan->priceFormatted() }}</span>
          <span class="text-sm text-ink-faint">/{{ $plan->interval }}</span>
        </div>
        <ul class="mt-6 flex-1 space-y-3 text-sm">
          @php
            $f = $plan->features ?? [];
            $lines = [
              ($f['max_staff'] ?? null) ? $f['max_staff'].' staff members' : 'Unlimited staff',
              ($f['max_bookings'] ?? null) ? number_format($f['max_bookings']).' bookings/mo' : 'Unlimited bookings',
              ($f['sms_quota'] ?? 0) > 0 ? number_format($f['sms_quota']).' SMS reminders' : 'Email reminders',
              ($f['branding_removed'] ?? false) ? 'No BookingHub branding' : 'BookingHub branding',
              'Online payments & invoices',
              'Real-time chat & reviews',
            ];
          @endphp
          @foreach ($lines as $line)
            <li class="flex items-start gap-2.5 text-ink-soft dark:text-paper/70">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-iris" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              {{ $line }}
            </li>
          @endforeach
        </ul>
        <div class="mt-6">
          <x-button href="{{ route('register') }}?intent=business" :variant="$highlight ? 'primary' : 'outline'" class="w-full">
            {{ $plan->price == 0 ? 'Start free' : 'Choose '.$plan->name }}
          </x-button>
        </div>
      </div>
    @endforeach
  </div>

  <p class="mt-10 text-center text-sm text-ink-faint">All plans include the availability engine, guest checkout, and the public marketplace listing.</p>
</section>
@endsection
