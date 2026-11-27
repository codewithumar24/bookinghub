@extends('layouts.dashboard')
@section('heading', 'Your team')
@section('content')
  <div class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">Add a team member</h2>
      <form method="POST" action="{{ route('business.staff.store') }}" class="mt-4 space-y-4">
        @csrf
        <x-input label="Name" name="name" required />
        <x-input label="Email" name="email" type="email" required hint="They'll use this to log in" />
        <x-input label="Title" name="title" hint="e.g. Senior Stylist" />
        <x-button type="submit" variant="primary" class="w-full">Add to team</x-button>
      </form>
    </x-card>

    <div>
      @if ($staff->isEmpty())
        <x-empty-state title="No team members yet">Add your first specialist to start assigning bookings.</x-empty-state>
      @else
        <div class="space-y-3">
          @foreach ($staff as $member)
            <div class="flex items-center justify-between rounded-xl2 border border-ink/10 bg-paper-raised p-4 dark:border-paper/10 dark:bg-night-raised">
              <div class="flex items-center gap-3">
                <img src="{{ $member->user->avatarUrl() }}" class="h-11 w-11 rounded-full" alt="">
                <div><p class="font-medium text-ink dark:text-paper">{{ $member->user->name }}</p><p class="text-sm text-ink-faint">{{ $member->title ?? 'Specialist' }}</p></div>
              </div>
              <form method="POST" action="{{ route('business.staff.destroy', $member) }}" onsubmit="return confirm('Deactivate this team member?')">@csrf @method('DELETE')
                <x-button type="submit" variant="ghost" size="sm" class="!text-pulse-deep">Remove</x-button>
              </form>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
@endsection
