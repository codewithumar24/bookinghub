@extends('layouts.dashboard')
@section('heading', 'Platform overview')
@section('subheading', 'The whole marketplace at a glance.')
@section('content')
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <x-stat label="Businesses" :value="number_format($stats['businesses'])" />
    <x-stat label="Active" :value="number_format($stats['active'])" />
    <x-stat label="Customers" :value="number_format($stats['customers'])" />
    <x-stat label="Bookings" :value="number_format($stats['bookings'])" />
    <x-stat label="GMV" :value="'$'.number_format($stats['revenue']/100)" hint="Paid, all time" />
  </div>

  <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">New businesses, last 30 days</h2>
      <canvas id="growth" height="120" class="mt-4"></canvas>
    </x-card>
    <x-card>
      <h2 class="font-display text-lg font-semibold text-ink dark:text-paper">Latest sign-ups</h2>
      <div class="mt-4 space-y-3">
        @foreach ($signups as $biz)
          <div class="flex items-center justify-between">
            <div><p class="text-sm font-medium text-ink dark:text-paper">{{ $biz->name }}</p><p class="text-xs text-ink-faint">{{ $biz->owner?->email }}</p></div>
            <x-badge :color="match($biz->status){'active'=>'green','pending'=>'amber',default=>'red'}">{{ ucfirst($biz->status) }}</x-badge>
          </div>
        @endforeach
      </div>
    </x-card>
  </div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  window.addEventListener('load', () => {
    const el = document.getElementById('growth'); if (!el || !window.Chart) return;
    const raw = @json($trend); const labels = [], data = [];
    for (let i = 29; i >= 0; i--) { const d = new Date(); d.setDate(d.getDate()-i); const k = d.toISOString().slice(0,10); labels.push(d.getDate()); data.push(raw[k]||0); }
    const dark = document.documentElement.classList.contains('dark');
    new Chart(el, { type: 'bar', data: { labels, datasets: [{ data, backgroundColor: '#5b3df5', borderRadius: 4 }] },
      options: { plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { color: dark?'#8a86a0':'#6b6580', maxTicksLimit: 10 } }, y: { grid: { color: dark?'#2b2743':'#eeebe3' }, ticks: { color: dark?'#8a86a0':'#6b6580', precision: 0 }, beginAtZero: true } } } });
  });
</script>
@endpush
