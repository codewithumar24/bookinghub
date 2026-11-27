<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ur','ar']) ? 'rtl' : 'ltr' }}">
<head>
  @include('partials.head')
</head>
<body class="min-h-screen bg-paper text-ink antialiased dark:bg-night dark:text-paper">
  @include('partials.navbar')

  @if (session('status'))
    <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,5000)"
         class="mx-auto mt-4 max-w-7xl px-5">
      <div class="flex items-center justify-between rounded-xl border border-iris/20 bg-iris-wash px-4 py-3 text-sm font-medium text-iris-deep dark:border-iris/30 dark:bg-iris/10 dark:text-iris-soft">
        <span>{{ session('status') }}</span>
        <button @click="show=false" class="text-iris-deep/60 hover:text-iris-deep dark:text-iris-soft">&times;</button>
      </div>
    </div>
  @endif

  <main>
    @yield('content')
  </main>

  @include('partials.footer')
  @stack('scripts')
</body>
</html>
