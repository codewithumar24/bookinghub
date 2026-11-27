@extends('layouts.dashboard')
@section('heading', 'My bookings')
@section('content')
  @if ($bookings->isEmpty())
    <x-empty-state title="No bookings yet">When you book with a business, it'll show up here. <a href="{{ route('marketplace') }}" class="font-semibold text-iris">Find one now</a>.</x-empty-state>
  @else
    <div class="overflow-hidden rounded-xl2 border border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised">
      <table class="w-full text-sm">
        <thead class="border-b border-ink/10 text-left text-xs uppercase tracking-wide text-ink-faint dark:border-paper/10">
          <tr><th class="px-5 py-3">Service</th><th class="px-5 py-3">When</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
        </thead>
        <tbody>
          @foreach ($bookings as $b)
            <tr class="border-b border-ink/5 last:border-0 dark:border-paper/5">
              <td class="px-5 py-4"><p class="font-medium text-ink dark:text-paper">{{ $b->service->name }}</p><p class="text-xs text-ink-faint">{{ $b->business->name }}</p></td>
              <td class="px-5 py-4 tabnum text-ink-soft dark:text-paper/70">{{ $b->starts_at->timezone($b->business->timezone)->format('M j, g:i A') }}</td>
              <td class="px-5 py-4"><x-badge :color="match($b->status){'confirmed'=>'iris','completed'=>'green','cancelled','no_show'=>'red',default=>'amber'}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</x-badge></td>
              <td class="px-5 py-4 text-right"><a href="{{ route('customer.bookings.show', $b) }}" class="font-semibold text-iris hover:underline">View</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-5">{{ $bookings->links() }}</div>
  @endif
@endsection
