@extends('layouts.auth')
@section('title', 'Verify your email — BookingHub')
@section('content')
  <h1 class="font-display text-3xl font-semibold text-ink dark:text-paper">Check your inbox.</h1>
  <p class="mt-2 text-sm leading-relaxed text-ink-soft dark:text-paper/70">We sent a verification link to your email. Click it to activate your account. Didn't get it? Resend below.</p>
  <div class="mt-8 flex flex-col gap-3">
    <form method="POST" action="{{ route('verification.send') }}">@csrf
      <x-button type="submit" variant="primary" size="lg" class="w-full">Resend verification email</x-button>
    </form>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button class="w-full rounded-lg px-4 py-2.5 text-sm font-medium text-ink-faint hover:text-ink dark:hover:text-paper">Log out</button>
    </form>
  </div>
@endsection
