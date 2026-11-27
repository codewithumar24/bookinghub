@extends('layouts.auth')
@section('title', 'Log in — BookingHub')
@section('content')
  <h1 class="font-display text-3xl font-semibold text-ink dark:text-paper">Welcome back.</h1>
  <p class="mt-1 text-sm text-ink-faint">Log in to manage your bookings.</p>

  <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4">
    @csrf
    <x-input label="Email" name="email" type="email" required autofocus />
    <label class="block">
      <span class="mb-1.5 flex items-center justify-between text-sm font-medium text-ink dark:text-paper">Password
        <a href="{{ route('password.request') }}" class="text-xs font-medium text-iris hover:underline">Forgot?</a></span>
      <input type="password" name="password" required class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
      @error('email')<span class="mt-1 block text-xs font-medium text-pulse-deep">{{ $message }}</span>@enderror
    </label>
    <label class="flex items-center gap-2 text-sm text-ink-soft dark:text-paper/70">
      <input type="checkbox" name="remember" class="rounded border-ink/20 text-iris focus:ring-iris/30"> Remember me
    </label>
    <x-button type="submit" variant="primary" size="lg" class="w-full">Log in</x-button>
  </form>

  <p class="mt-6 text-center text-sm text-ink-faint">New here? <a href="{{ route('register') }}" class="font-semibold text-iris hover:underline">Create an account</a></p>
@endsection
