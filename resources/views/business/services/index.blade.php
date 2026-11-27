@extends('layouts.dashboard')
@section('heading', 'Services')
@section('content')
  <div class="mb-5 flex justify-end"><x-button href="{{ route('business.services.create') }}" variant="primary">+ New service</x-button></div>
  @if ($services->isEmpty())
    <x-empty-state title="No services yet">Add your first service so clients can book it.<br><a href="{{ route('business.services.create') }}" class="mt-2 inline-block font-semibold text-iris">Create a service</a></x-empty-state>
  @else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      @foreach ($services as $service)
        <x-card>
          <div class="flex items-start justify-between">
            <div>
              <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">{{ $service->name }}</h3>
              <p class="mt-0.5 text-sm text-ink-faint">{{ $service->duration_min }} min · {{ $service->priceFormatted() }}</p>
            </div>
            @unless ($service->is_active)<x-badge color="amber">Hidden</x-badge>@endunless
          </div>
          <p class="mt-2 text-xs text-ink-faint">{{ $service->bookings_count }} bookings</p>
          <div class="mt-4 flex gap-2">
            <x-button href="{{ route('business.services.edit', $service) }}" variant="outline" size="sm">Edit</x-button>
            <form method="POST" action="{{ route('business.services.destroy', $service) }}" onsubmit="return confirm('Remove this service?')">@csrf @method('DELETE')
              <x-button type="submit" variant="ghost" size="sm" class="!text-pulse-deep">Delete</x-button>
            </form>
          </div>
        </x-card>
      @endforeach
    </div>
    <div class="mt-5">{{ $services->links() }}</div>
  @endif
@endsection
