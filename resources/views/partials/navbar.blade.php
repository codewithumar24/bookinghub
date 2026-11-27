{{-- Marketing / public top navigation --}}
<header x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 12"
        :class="scrolled ? 'border-ink/10 bg-paper/85 dark:bg-night/85 backdrop-blur-md' : 'border-transparent'"
        class="sticky top-0 z-50 border-b transition-colors">
  <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4">
    <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
      <span class="grid h-9 w-9 place-items-center rounded-lg bg-ink text-paper dark:bg-paper dark:text-ink">
        <span class="font-display text-lg font-bold leading-none">B</span>
      </span>
      <span class="font-display text-xl font-semibold tracking-tight text-ink dark:text-paper">BookingHub</span>
    </a>

    <div class="hidden items-center gap-8 md:flex">
      <a href="{{ route('marketplace') }}" class="text-sm font-medium text-ink-soft transition hover:text-ink dark:text-paper/70 dark:hover:text-paper">Browse businesses</a>
      <a href="{{ route('pricing') }}" class="text-sm font-medium text-ink-soft transition hover:text-ink dark:text-paper/70 dark:hover:text-paper">Pricing</a>
      <a href="{{ route('home') }}#how" class="text-sm font-medium text-ink-soft transition hover:text-ink dark:text-paper/70 dark:hover:text-paper">How it works</a>
    </div>

    <div class="flex items-center gap-2">
      <button @click="toggleTheme()" title="Toggle theme"
              class="grid h-9 w-9 place-items-center rounded-lg text-ink-soft transition hover:bg-ink/5 dark:text-paper/70 dark:hover:bg-paper/10">
        <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.4-6.4-1.4 1.4M7 17l-1.4 1.4m0-12.8L7 7m10 10 1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
        <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
      </button>

      @auth
        @include('partials.notification-bell')
        <a href="{{ route('dashboard.redirect') }}"
           class="hidden rounded-lg bg-iris px-4 py-2 text-sm font-semibold text-white shadow-lift transition hover:bg-iris-deep sm:inline-block">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">@csrf
          <button class="rounded-lg px-3 py-2 text-sm font-medium text-ink-soft hover:text-ink dark:text-paper/70">Log out</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-ink hover:bg-ink/5 dark:text-paper dark:hover:bg-paper/10 sm:inline-block">Log in</a>
        <a href="{{ route('register') }}"
           class="rounded-lg bg-ink px-4 py-2 text-sm font-semibold text-paper shadow-lift transition hover:-translate-y-0.5 dark:bg-paper dark:text-ink">Get started</a>
      @endauth

      <button @click="open = !open" class="grid h-9 w-9 place-items-center rounded-lg text-ink md:hidden dark:text-paper">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path x-show="!open" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/><path x-show="open" x-cloak stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
  </nav>

  <div x-show="open" x-cloak x-transition class="border-t border-ink/10 bg-paper px-5 py-4 md:hidden dark:border-paper/10 dark:bg-night">
    <div class="flex flex-col gap-1">
      <a href="{{ route('marketplace') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink hover:bg-ink/5 dark:text-paper dark:hover:bg-paper/10">Browse businesses</a>
      <a href="{{ route('pricing') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink hover:bg-ink/5 dark:text-paper dark:hover:bg-paper/10">Pricing</a>
      @auth
        <a href="{{ route('dashboard.redirect') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-iris">Go to dashboard</a>
      @else
        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink dark:text-paper">Log in</a>
        <a href="{{ route('register') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-iris">Get started free</a>
      @endauth
    </div>
  </div>
</header>
