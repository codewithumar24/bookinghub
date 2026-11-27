@extends('layouts.dashboard')
@section('heading', $service->exists ? 'Edit service' : 'New service')
@section('content')
  <form method="POST" action="{{ $service->exists ? route('business.services.update', $service) : route('business.services.store') }}" class="mx-auto max-w-xl space-y-5">
    @csrf @if ($service->exists) @method('PUT') @endif
    <x-card>
      <div class="space-y-4">
        <x-input label="Service name" name="name" :value="$service->name" required />
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Description</span>
          <textarea name="description" rows="3" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">{{ old('description', $service->description) }}</textarea>
        </label>
        <div class="grid gap-4 sm:grid-cols-2">
          <x-input label="Duration (min)" name="duration_min" type="number" :value="$service->duration_min ?? 30" required />
          <x-input label="Price" name="price" type="number" step="0.01" :value="$service->exists ? number_format($service->price/100,2,'.','') : ''" required hint="In your currency" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <x-input label="Buffer before (min)" name="buffer_before" type="number" :value="$service->buffer_before ?? 0" />
          <x-input label="Buffer after (min)" name="buffer_after" type="number" :value="$service->buffer_after ?? 0" />
        </div>
        <label class="flex items-center gap-2 text-sm text-ink dark:text-paper">
          <input type="checkbox" name="is_active" value="1" @checked($service->is_active ?? true) class="rounded border-ink/20 text-iris focus:ring-iris/30"> Visible & bookable
        </label>
      </div>
    </x-card>
    <div class="flex gap-3">
      <x-button href="{{ route('business.services.index') }}" variant="outline">Cancel</x-button>
      <x-button type="submit" variant="primary" class="flex-1">{{ $service->exists ? 'Save changes' : 'Create service' }}</x-button>
    </div>
  </form>
@endsection
