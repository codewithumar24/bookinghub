<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>@include('partials.head')</head>
<body class="min-h-screen bg-paper text-ink antialiased dark:bg-night dark:text-paper">
  <div class="grid min-h-screen lg:grid-cols-2">
    {{-- Brand side --}}
    <div class="relative hidden overflow-hidden bg-ink p-12 text-paper lg:flex lg:flex-col lg:justify-between dark:bg-night-raised">
      <div class="grain absolute inset-0 opacity-40"></div>
      <a href="{{ route('home') }}" class="relative flex items-center gap-2.5">
        <span class="grid h-9 w-9 place-items-center rounded-lg bg-paper text-ink"><span class="font-display text-lg font-bold">B</span></span>
        <span class="font-display text-xl font-semibold">BookingHub</span>
      </a>
      <div class="relative">
        <div class="ticket-notch max-w-sm overflow-hidden rounded-xl2 border-2 border-paper/20 bg-white/5 backdrop-blur" style="--notch:#100e1a">
          <div class="flex items-center justify-between bg-paper px-5 py-3 text-ink"><span class="font-display text-sm font-semibold">Booking confirmed</span><span class="font-mono text-xs">BH-2K9X4P</span></div>
          <div class="p-5">
            <p class="font-display text-lg font-semibold">Balayage & Gloss</p>
            <p class="text-sm text-paper/60">Velvet & Co. Hair Studio</p>
            <div class="my-4 border-t border-dashed border-paper/20"></div>
            <div class="flex justify-between text-sm"><span class="text-paper/60">Tomorrow · 11:00 AM</span><span class="font-semibold text-pulse">Paid</span></div>
          </div>
        </div>
        <h2 class="mt-8 max-w-md font-display text-3xl font-semibold leading-tight">The booking platform your clients will actually enjoy using.</h2>
      </div>
      <p class="relative font-mono text-xs text-paper/50">your time, confirmed.</p>
    </div>

    {{-- Form side --}}
    <div class="flex items-center justify-center p-6 sm:p-12">
      <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2.5 lg:hidden">
          <span class="grid h-9 w-9 place-items-center rounded-lg bg-ink text-paper dark:bg-paper dark:text-ink"><span class="font-display text-lg font-bold">B</span></span>
          <span class="font-display text-xl font-semibold">BookingHub</span>
        </a>
        @if (session('status') && is_string(session('status')))
          <div class="mb-5 rounded-lg border border-iris/20 bg-iris-wash px-4 py-3 text-sm font-medium text-iris-deep dark:bg-iris/10 dark:text-iris-soft">{{ session('status') }}</div>
        @endif
        @yield('content')
      </div>
    </div>
  </div>
  @stack('scripts')
</body>
</html>
