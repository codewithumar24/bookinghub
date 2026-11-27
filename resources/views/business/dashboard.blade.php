@extends('layouts.dashboard')
@section('heading', 'Overview')
@section('subheading', 'How your business is doing today.')
@section('content')
  @php $currency = optional(auth()->user()->currentBusiness())->currency ?? 'USD'; @endphp
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="Today" :value="$today->count()" hint="Appointments" />
    <x-stat label="Upcoming" :value="$upcoming" hint="Confirmed ahead" />
    <x-stat label="Revenue (mo)" :value="$currency.' '.number_format($revenueThisMonth/100, 0)" hint="Paid this month" />
    <x-stat label="Top service" :value="$topServices->first()?->service?->name ? \Illuminate\Support\Str::limit($topServices->first()->service->name, 12) : '—'" hint="Most booked" />
  </div>

  <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
    <x-card>
      <div class="flex items-center justify-between">
        <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">Bookings, last 14 days</h2>
      </div>
      <canvas id="trendChart" height="120" class="mt-4"></canvas>
    </x-card>

    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">Today's schedule</h2>
      <div class="mt-4 space-y-3">
        @forelse ($today as $b)
          <div class="flex items-center gap-3">
            <div class="w-16 shrink-0 text-right font-mono text-sm font-semibold text-iris tabnum">{{ $b->starts_at->timezone(auth()->user()->currentBusiness()->timezone)->format('g:i A') }}</div>
            <div class="h-8 w-px bg-ink/10 dark:bg-paper/10"></div>
            <div class="min-w-0">
              <p class="truncate text-sm font-medium text-ink dark:text-paper">{{ $b->service->name }}</p>
              <p class="truncate text-xs text-ink-faint">{{ $b->customerName() }} @if($b->staff)· {{ $b->staff->name }}@endif</p>
            </div>
          </div>
        @empty
          <p class="py-6 text-center text-sm text-ink-faint">No appointments today. Enjoy the calm.</p>
        @endforelse
      </div>
    </x-card>
  </div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  window.addEventListener('load', () => {
    const el = document.getElementById('trendChart'); if (!el || !window.Chart) return;
    const raw = @json($trend);
    const labels = [], data = [];
    for (let i = 13; i >= 0; i--) { const d = new Date(); d.setDate(d.getDate()-i); const k = d.toISOString().slice(0,10); labels.push(d.toLocaleDateString(undefined,{month:'short',day:'numeric'})); data.push(raw[k] || 0); }
    const dark = document.documentElement.classList.contains('dark');
    new Chart(el, { type: 'line', data: { labels, datasets: [{ data, borderColor: '#5b3df5', backgroundColor: 'rgba(91,61,245,.12)', fill: true, tension: .4, pointRadius: 0, borderWidth: 2 }] },
      options: { plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { color: dark?'#8a86a0':'#6b6580', maxTicksLimit: 7 } }, y: { grid: { color: dark?'#2b2743':'#eeebe3' }, ticks: { color: dark?'#8a86a0':'#6b6580', precision: 0 }, beginAtZero: true } } } });
  });
</script>
@endpush
