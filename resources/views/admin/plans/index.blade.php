@extends('layouts.dashboard')
@section('heading', 'Subscription plans')
@section('content')
  <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
    <div class="grid gap-4 sm:grid-cols-2">
      @foreach ($plans as $plan)
        <x-card>
          <div class="flex items-center justify-between">
            <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">{{ $plan->name }}</h3>
            <span class="font-display text-xl font-semibold text-iris tabnum">{{ $plan->priceFormatted() }}</span>
          </div>
          <ul class="mt-3 space-y-1 text-sm text-ink-faint">
            <li>Staff: {{ $plan->feature('max_staff') ?? 'Unlimited' }}</li>
            <li>Bookings: {{ $plan->feature('max_bookings') ? number_format($plan->feature('max_bookings')) : 'Unlimited' }}/mo</li>
            <li>SMS: {{ number_format($plan->feature('sms_quota') ?? 0) }}</li>
          </ul>
        </x-card>
      @endforeach
    </div>

    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">New plan</h2>
      <form method="POST" action="{{ route('admin.plans.store') }}" class="mt-4 space-y-3">
        @csrf
        <x-input label="Name" name="name" required />
        <x-input label="Price" name="price" type="number" step="0.01" required />
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Billing</span>
          <select name="interval" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm dark:border-paper/15 dark:bg-night dark:text-paper"><option value="month">Monthly</option><option value="year">Yearly</option></select>
        </label>
        <div class="grid grid-cols-3 gap-2">
          <x-input label="Staff" name="max_staff" type="number" />
          <x-input label="Bookings" name="max_bookings" type="number" />
          <x-input label="SMS" name="sms_quota" type="number" />
        </div>
        <label class="flex items-center gap-2 text-sm text-ink dark:text-paper"><input type="checkbox" name="branding_removed" value="1" class="rounded border-ink/20 text-iris"> Remove branding</label>
        <x-button type="submit" variant="primary" class="w-full">Create plan</x-button>
      </form>
    </x-card>
  </div>
@endsection
