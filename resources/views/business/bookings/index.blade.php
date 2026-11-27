@extends('layouts.dashboard')
@section('heading', 'Bookings')
@section('content')
  <div class="mb-5 flex flex-wrap gap-2">
    @foreach (['' => 'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $key => $label)
      <a href="{{ route('business.bookings.index', array_filter(['status' => $key])) }}"
         class="rounded-full px-3 py-1.5 text-sm font-medium {{ ($status ?? '') === $key ? 'bg-iris text-white' : 'bg-paper-raised text-ink-soft hover:bg-ink/5 dark:bg-night-raised dark:text-paper/70' }}">{{ $label }}</a>
    @endforeach
  </div>

  @if ($bookings->isEmpty())
    <x-empty-state title="No bookings here">When clients book, they'll appear in this list.</x-empty-state>
  @else
    <div class="overflow-x-auto rounded-xl2 border border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised">
      <table class="w-full text-sm">
        <thead class="border-b border-ink/10 text-left text-xs uppercase tracking-wide text-ink-faint dark:border-paper/10">
          <tr><th class="px-5 py-3">Client</th><th class="px-5 py-3">Service</th><th class="px-5 py-3">When</th><th class="px-5 py-3">Staff</th><th class="px-5 py-3">Status</th></tr>
        </thead>
        <tbody>
          @foreach ($bookings as $b)
            <tr class="border-b border-ink/5 last:border-0 dark:border-paper/5">
              <td class="px-5 py-4"><p class="font-medium text-ink dark:text-paper">{{ $b->customerName() }}</p><p class="text-xs text-ink-faint font-mono">{{ $b->reference }}</p></td>
              <td class="px-5 py-4 text-ink-soft dark:text-paper/70">{{ $b->service->name }}</td>
              <td class="px-5 py-4 tabnum text-ink-soft dark:text-paper/70">{{ $b->starts_at->timezone($b->business->timezone)->format('M j, g:i A') }}</td>
              <td class="px-5 py-4 text-ink-soft dark:text-paper/70">{{ $b->staff?->name ?? '—' }}</td>
              <td class="px-5 py-4">
                <form method="POST" action="{{ route('business.bookings.status', $b) }}">@csrf @method('PATCH')
                  <select name="status" onchange="this.form.submit()" class="rounded-lg border-ink/15 bg-paper py-1.5 pl-2.5 pr-8 text-xs font-semibold text-ink dark:border-paper/15 dark:bg-night dark:text-paper">
                    @foreach (['pending','confirmed','completed','cancelled','no_show'] as $s)
                      <option value="{{ $s }}" @selected($b->status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-5">{{ $bookings->links() }}</div>
  @endif
@endsection
