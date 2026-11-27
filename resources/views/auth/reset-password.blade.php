@extends('layouts.auth')
@section('title', 'Choose a new password — BookingHub')
@section('content')
  <h1 class="font-display text-3xl font-semibold text-ink dark:text-paper">Choose a new password.</h1>
  <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <x-input label="Email" name="email" type="email" :value="$email" required />
    <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">New password</span>
      <input type="password" name="password" required class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
      @error('password')<span class="mt-1 block text-xs font-medium text-pulse-deep">{{ $message }}</span>@enderror
    </label>
    <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Confirm password</span>
      <input type="password" name="password_confirmation" required class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
    </label>
    <x-button type="submit" variant="primary" size="lg" class="w-full">Reset password</x-button>
  </form>
@endsection
