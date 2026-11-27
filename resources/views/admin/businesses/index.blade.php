@extends('layouts.dashboard')
@section('heading', 'Businesses')
@section('content')
  <form method="GET" class="mb-5 flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search businesses…" class="flex-1 rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm dark:border-paper/15 dark:bg-night-raised dark:text-paper">
    <select name="status" onchange="this.form.submit()" class="rounded-lg border-ink/15 bg-paper-raised px-3 py-2.5 text-sm dark:border-paper/15 dark:bg-night-raised dark:text-paper">
      <option value="">All statuses</option>
      @foreach (['pending','active','suspended'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach
    </select>
    <x-button type="submit" variant="ink">Filter</x-button>
  </form>

  <div class="overflow-x-auto rounded-xl2 border border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised">
    <table class="w-full text-sm">
      <thead class="border-b border-ink/10 text-left text-xs uppercase tracking-wide text-ink-faint dark:border-paper/10">
        <tr><th class="px-5 py-3">Business</th><th class="px-5 py-3">Owner</th><th class="px-5 py-3">Plan</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
      </thead>
      <tbody>
        @foreach ($businesses as $biz)
          <tr class="border-b border-ink/5 last:border-0 dark:border-paper/5">
            <td class="px-5 py-4"><p class="font-medium text-ink dark:text-paper">{{ $biz->name }}</p><p class="text-xs text-ink-faint">{{ $biz->category?->name }}</p></td>
            <td class="px-5 py-4 text-ink-soft dark:text-paper/70">{{ $biz->owner?->name }}</td>
            <td class="px-5 py-4 text-ink-soft dark:text-paper/70">{{ $biz->plan?->name ?? 'Free' }}</td>
            <td class="px-5 py-4">
              <form method="POST" action="{{ route('admin.businesses.status', $biz) }}">@csrf @method('PATCH')
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-ink/15 bg-paper py-1.5 pl-2.5 pr-8 text-xs font-semibold dark:border-paper/15 dark:bg-night dark:text-paper">
                  @foreach (['pending','active','suspended'] as $s)<option value="{{ $s }}" @selected($biz->status===$s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
              </form>
            </td>
            <td class="px-5 py-4 text-right">
              <form method="POST" action="{{ route('admin.businesses.impersonate', $biz) }}">@csrf
                <button class="text-xs font-semibold text-iris hover:underline">Impersonate</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-5">{{ $businesses->links() }}</div>
@endsection
