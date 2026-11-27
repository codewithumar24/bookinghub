<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ur','ar']) ? 'rtl' : 'ltr' }}">
<head>
  @include('partials.head')
</head>
<body class="min-h-screen bg-paper-sunk text-ink antialiased dark:bg-night dark:text-paper"
      x-data="{ sidebar: false }">

  @php
    $u = auth()->user();
    $ic = fn ($p) => '<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">'.$p.'</svg>';
    $icons = [
      'home' => $ic('<path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-8 9 8M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>'),
      'calendar' => $ic('<path stroke-linecap="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>'),
      'grid' => $ic('<path stroke-linecap="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>'),
      'users' => $ic('<path stroke-linecap="round" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M10 10a3 3 0 100-6 3 3 0 000 6zM21 20v-2a4 4 0 00-3-3.87M16 4.13A4 4 0 0116 12"/>'),
      'chat' => $ic('<path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8m-8-4h8m-4 8H7l-3 3V6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2z"/>'),
      'tag' => $ic('<path stroke-linecap="round" d="M7 7h.01M3 5v6l8 8 6-6-8-8H3z"/>'),
      'building' => $ic('<path stroke-linecap="round" d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h1m4 0h1M9 11h1m4 0h1M9 15h1m4 0h1"/>'),
    ];
    $nav = [];
    if ($u?->isCustomer()) {
      $nav = [
        ['route' => 'customer.dashboard', 'label' => 'Overview', 'icon' => $icons['home']],
        ['route' => 'customer.bookings.index', 'label' => 'My bookings', 'icon' => $icons['calendar']],
        ['route' => 'chat.index', 'label' => 'Messages', 'icon' => $icons['chat']],
        ['route' => 'marketplace', 'label' => 'Book more', 'icon' => $icons['grid']],
      ];
    } elseif ($u?->isBusinessOwner()) {
      $nav = [
        ['route' => 'business.dashboard', 'label' => 'Overview', 'icon' => $icons['home']],
        ['route' => 'business.bookings.index', 'label' => 'Bookings', 'icon' => $icons['calendar']],
        ['route' => 'business.services.index', 'label' => 'Services', 'icon' => $icons['tag']],
        ['route' => 'business.staff.index', 'label' => 'Team', 'icon' => $icons['users']],
        ['route' => 'chat.index', 'label' => 'Messages', 'icon' => $icons['chat']],
      ];
    } elseif ($u?->isStaff()) {
      $nav = [
        ['route' => 'staff.dashboard', 'label' => 'My schedule', 'icon' => $icons['calendar']],
        ['route' => 'chat.index', 'label' => 'Messages', 'icon' => $icons['chat']],
      ];
    } elseif ($u?->isSuperAdmin()) {
      $nav = [
        ['route' => 'admin.dashboard', 'label' => 'Overview', 'icon' => $icons['home']],
        ['route' => 'admin.businesses.index', 'label' => 'Businesses', 'icon' => $icons['building']],
        ['route' => 'admin.plans.index', 'label' => 'Plans', 'icon' => $icons['tag']],
      ];
    }
  @endphp

  <div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-ink/10 bg-paper transition-transform lg:static dark:border-paper/10 dark:bg-night-raised">
      <div class="flex h-16 items-center gap-2.5 border-b border-ink/10 px-5 dark:border-paper/10">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          <span class="grid h-8 w-8 place-items-center rounded-lg bg-ink text-paper dark:bg-paper dark:text-ink"><span class="font-display font-bold">B</span></span>
          <span class="font-display text-lg font-semibold text-ink dark:text-paper">BookingHub</span>
        </a>
      </div>

      <nav class="flex-1 space-y-1 overflow-y-auto p-3">
        @foreach ($nav as $item)
          @php $active = request()->routeIs($item['active'] ?? $item['route'].'*'); @endphp
          <a href="{{ route($item['route']) }}"
             class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                    {{ $active ? 'bg-iris text-white shadow-lift' : 'text-ink-soft hover:bg-ink/5 dark:text-paper/70 dark:hover:bg-paper/10' }}">
            {!! $item['icon'] !!}
            <span>{{ $item['label'] }}</span>
            @if (!empty($item['badge']))
              <span class="ml-auto rounded-full bg-pulse px-1.5 text-[11px] font-bold text-white">{{ $item['badge'] }}</span>
            @endif
          </a>
        @endforeach
      </nav>

      <div class="border-t border-ink/10 p-3 dark:border-paper/10">
        <div class="flex items-center gap-3 rounded-lg px-2 py-2">
          <img src="{{ $u?->avatarUrl() }}" alt="" class="h-9 w-9 rounded-full">
          <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-ink dark:text-paper">{{ $u?->name }}</p>
            <p class="truncate text-xs text-ink-faint">{{ $u?->getRoleNames()->first() ? str($u->getRoleNames()->first())->headline() : '' }}</p>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">@csrf
          <button class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-ink-soft hover:bg-ink/5 dark:text-paper/70 dark:hover:bg-paper/10">Log out</button>
        </form>
      </div>
    </aside>

    <div x-show="sidebar" x-cloak @click="sidebar=false" class="fixed inset-0 z-30 bg-ink/40 lg:hidden"></div>

    {{-- Main column --}}
    <div class="flex min-w-0 flex-1 flex-col">
      <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-ink/10 bg-paper/85 px-5 backdrop-blur dark:border-paper/10 dark:bg-night/85">
        <div class="flex items-center gap-3">
          <button @click="sidebar=true" class="grid h-9 w-9 place-items-center rounded-lg text-ink lg:hidden dark:text-paper">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
          </button>
          <div>
            <h1 class="font-display text-lg font-semibold text-ink dark:text-paper">@yield('heading', 'Dashboard')</h1>
            @hasSection('subheading')<p class="text-xs text-ink-faint">@yield('subheading')</p>@endif
          </div>
        </div>
        <div class="flex items-center gap-2">
          @if (session('impersonator_id'))
            <form method="POST" action="{{ route('admin.stop-impersonating') }}">@csrf
              <button class="rounded-lg bg-pulse/10 px-3 py-1.5 text-xs font-semibold text-pulse-deep">Stop impersonating</button>
            </form>
          @endif
          <button @click="toggleTheme()" class="grid h-9 w-9 place-items-center rounded-lg text-ink-soft hover:bg-ink/5 dark:text-paper/70 dark:hover:bg-paper/10">
            <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.4-6.4-1.4 1.4M7 17l-1.4 1.4m0-12.8L7 7m10 10 1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
            <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
          </button>
          @include('partials.notification-bell')
        </div>
      </header>

      @if (session('status'))
        <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,5000)" class="px-5 pt-4">
          <div class="rounded-xl border border-iris/20 bg-iris-wash px-4 py-3 text-sm font-medium text-iris-deep dark:border-iris/30 dark:bg-iris/10 dark:text-iris-soft">{{ session('status') }}</div>
        </div>
      @endif

      <main class="flex-1 p-5 lg:p-7">
        @yield('content')
      </main>
    </div>
  </div>
  @stack('scripts')
</body>
</html>
