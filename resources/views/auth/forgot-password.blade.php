@extends('layouts.auth')
@section('title', 'Reset password — BookingHub')
@section('content')
  <h1 class="font-display text-3xl font-semibold text-ink dark:text-paper">Forgot your password?</h1>
  <p class="mt-1 text-sm text-ink-faint">Enter your email and we'll send a reset link.</p>
  <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-4">
    @csrf
    <x-input label="Email" name="email" type="email" required autofocus />
    <x-button type="submit" variant="primary" size="lg" class="w-full">Send reset link</x-button>
  </form>
  <p class="mt-6 text-center text-sm text-ink-faint"><a href="{{ route('login') }}" class="font-semibold text-iris hover:underline">Back to log in</a></p>
@endsection
