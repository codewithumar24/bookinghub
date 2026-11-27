@extends('layouts.dashboard')
@section('heading', 'Set up your business')
@section('subheading', 'A few details and you\'re live.')
@section('content')
  <form method="POST" action="{{ route('business.onboarding.store') }}" class="mx-auto max-w-2xl space-y-6">
    @csrf
    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">The basics</h2>
      <div class="mt-4 space-y-4">
        <x-input label="Business name" name="name" :value="$business?->name" required />
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Category</span>
          <select name="category_id" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
            <option value="">Choose one…</option>
            @foreach ($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
          </select>
        </label>
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Short description</span>
          <textarea name="description" rows="3" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper" placeholder="Tell clients what you do best…"></textarea>
        </label>
        <div class="grid gap-4 sm:grid-cols-2">
          <x-input label="City" name="city" />
          <x-input label="Country code" name="country" value="US" hint="Two letters, e.g. US" />
        </div>
        <x-input label="Address" name="address" />
      </div>
    </x-card>

    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">Hours & locale</h2>
      <div class="mt-4 space-y-4">
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Timezone</span>
            <select name="timezone" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
              @foreach (['America/New_York','America/Chicago','America/Denver','America/Los_Angeles','Europe/London','Asia/Karachi','Asia/Dubai'] as $tz)
                <option value="{{ $tz }}" @selected($tz === ($business?->timezone ?? 'America/Chicago'))>{{ $tz }}</option>
              @endforeach
            </select>
          </label>
          <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Currency</span>
            <select name="currency" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper">
              @foreach (['USD','EUR','GBP','PKR','AED'] as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach
            </select>
          </label>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <x-input label="Opens at" name="open_time" type="time" value="09:00" required />
          <x-input label="Closes at" name="close_time" type="time" value="18:00" required />
        </div>
        <div>
          <span class="mb-2 block text-sm font-medium text-ink dark:text-paper">Open days</span>
          <div class="flex flex-wrap gap-2">
            @foreach (['Sun'=>0,'Mon'=>1,'Tue'=>2,'Wed'=>3,'Thu'=>4,'Fri'=>5,'Sat'=>6] as $name => $d)
              <label class="cursor-pointer">
                <input type="checkbox" name="open_days[]" value="{{ $d }}" @checked($d !== 0) class="peer sr-only">
                <span class="inline-block rounded-lg border border-ink/15 px-3 py-2 text-sm font-medium text-ink-soft peer-checked:border-iris peer-checked:bg-iris peer-checked:text-white dark:border-paper/15 dark:text-paper/70">{{ $name }}</span>
              </label>
            @endforeach
          </div>
        </div>
        <label class="block"><span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Brand colour</span>
          <input type="color" name="brand_color" value="#5b3df5" class="h-11 w-20 rounded-lg border border-ink/15 dark:border-paper/15">
        </label>
      </div>
    </x-card>

    <x-button type="submit" variant="primary" size="lg" class="w-full">Launch my business</x-button>
  </form>
@endsection
