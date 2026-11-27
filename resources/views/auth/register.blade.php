@extends('layouts.auth')
@section('title', 'Sign up — BookingHub')
@section('content')
  <div x-data="{ intent: '{{ old('intent', $intent ?? 'customer') }}' }">
    <h1 class="font-display text-3xl font-semibold text-ink dark:text-paper">Create your account.</h1>
    <p class="mt-1 text-sm text-ink-faint">Free to start. No card required.</p>

    {{-- Intent switch --}}
    <div class="mt-6 grid grid-cols-2 gap-2 rounded-xl border border-ink/10 bg-paper-sunk p-1 dark:border-paper/10 dark:bg-night-raised">
      <button type="button" @click="intent='customer'" :class="intent==='customer' ? 'bg-paper-raised shadow-sm text-ink dark:bg-night dark:text-paper' : 'text-ink-faint'" class="rounded-lg px-3 py-2 text-sm font-semibold transition">I'm booking</button>
      <button type="button" @click="intent='business'" :class="intent==='business' ? 'bg-paper-raised shadow-sm text-ink dark:bg-night dark:text-paper' : 'text-ink-faint'" class="rounded-lg px-3 py-2 text-sm font-semibold transition">I run a business</button>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
      @csrf
      <input type="hidden" name="intent" :value="intent">
      <div x-show="intent==='business'" x-transition>
        <x-input label="Business name" name="business_name" value="{{ old('business_name') }}" />
      </div>
      <x-input label="Your name" name="name" required />
      <x-input label="Email" name="email" type="email" required />
      <x-input label="Phone" name="phone" type="tel" hint="For SMS reminders (optional)" />
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Password <span class="text-pulse">*</span></span>
          <input type="password" name="password" required class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
          @error('password')<span class="mt-1 block text-xs font-medium text-pulse-deep">{{ $message }}</span>@enderror
        </label>
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Confirm <span class="text-pulse">*</span></span>
          <input type="password" name="password_confirmation" required class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
        </label>
      </div>
      <x-button type="submit" variant="primary" size="lg" class="w-full">
        <span x-show="intent==='customer'">Create account</span>
        <span x-show="intent==='business'" x-cloak>Start free trial</span>
      </x-button>
    </form>
    <p class="mt-6 text-center text-sm text-ink-faint">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-iris hover:underline">Log in</a></p>
  </div>
@endsection
