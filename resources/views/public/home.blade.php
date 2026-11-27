@extends('layouts.app')

@section('title', 'BookingHub — your time, confirmed')

@section('content')
{{-- ══════════════════ HERO ══════════════════ --}}
<section class="relative overflow-hidden">
  <div class="grain absolute inset-0"></div>
  <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 pb-16 pt-14 lg:grid-cols-[1.05fr_.95fr] lg:pb-24 lg:pt-20">
    {{-- Left: editorial headline --}}
    <div>
      <span class="inline-flex items-center gap-2 rounded-full border border-ink/10 bg-paper-raised px-3 py-1 text-xs font-semibold text-ink-soft dark:border-paper/10 dark:bg-night-raised dark:text-paper/70">
        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-pulse"></span>
        {{ number_format($stats['businesses']) }}+ businesses taking bookings
      </span>

      <h1 class="mt-6 font-display text-5xl font-semibold leading-[0.98] text-ink sm:text-6xl lg:text-7xl dark:text-paper">
        <span class="hero-line block">Booking that</span>
        <span class="hero-line block">feels like a</span>
        <span class="hero-line block text-iris">handshake<span class="text-pulse">.</span></span>
      </h1>

      <p class="hero-fade mt-6 max-w-md text-lg leading-relaxed text-ink-soft dark:text-paper/70">
        Give your clients a booking page they actually enjoy using. Take deposits, kill no-shows with automatic reminders, and run the whole thing from one calm dashboard.
      </p>

      <div class="hero-fade mt-8 flex flex-wrap items-center gap-3">
        <x-button href="{{ route('register') }}?intent=business" variant="ink" size="lg">
          Start taking bookings
          <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </x-button>
        <x-button href="{{ route('marketplace') }}" variant="outline" size="lg">Explore the marketplace</x-button>
      </div>

      <div class="hero-fade mt-10 flex flex-wrap gap-8">
        <div>
          <p class="font-display text-3xl font-semibold tabnum text-ink dark:text-paper" data-count="{{ $stats['bookings'] }}">0</p>
          <p class="text-xs font-medium uppercase tracking-wide text-ink-faint">Bookings made</p>
        </div>
        <div>
          <p class="font-display text-3xl font-semibold tabnum text-ink dark:text-paper" data-count="{{ $stats['cities'] }}">0</p>
          <p class="text-xs font-medium uppercase tracking-wide text-ink-faint">Cities</p>
        </div>
        <div>
          <p class="font-display text-3xl font-semibold tabnum text-ink dark:text-paper">4.9</p>
          <p class="text-xs font-medium uppercase tracking-wide text-ink-faint">Avg. rating</p>
        </div>
      </div>
    </div>

    {{-- Right: the signature "ticket" — a live-looking confirmed booking --}}
    <div class="hero-ticket relative mx-auto w-full max-w-sm">
      <div class="absolute -inset-6 -z-10 animate-float rounded-[2rem] bg-gradient-to-tr from-iris/20 via-transparent to-pulse/20 blur-2xl"></div>
      <div class="ticket-notch overflow-hidden rounded-xl2 border-2 border-ink bg-paper-raised shadow-lift dark:border-paper/30 dark:bg-night-raised" style="--notch:#f6f4ef">
        <div class="flex items-center justify-between bg-ink px-5 py-3 text-paper dark:bg-paper dark:text-ink">
          <span class="font-display text-sm font-semibold">Booking confirmed</span>
          <span class="font-mono text-xs">BH-8F3K2A</span>
        </div>
        <div class="p-5">
          <div class="flex items-center gap-3">
            <img src="{{ route('avatar.initials', ['name' => 'Velvet Co']) }}" class="h-11 w-11 rounded-lg" alt="">
            <div>
              <p class="font-display text-base font-semibold text-ink dark:text-paper">Signature Cut & Style</p>
              <p class="text-sm text-ink-faint">Velvet & Co. Hair Studio</p>
            </div>
          </div>
          <div class="my-4 border-t border-dashed border-ink/20 dark:border-paper/20"></div>
          <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <div><dt class="text-ink-faint">Date</dt><dd class="font-medium text-ink tabnum dark:text-paper">Fri, 14 Jun</dd></div>
            <div><dt class="text-ink-faint">Time</dt><dd class="font-medium text-ink tabnum dark:text-paper">2:30 PM</dd></div>
            <div><dt class="text-ink-faint">With</dt><dd class="font-medium text-ink dark:text-paper">Nadia R.</dd></div>
            <div><dt class="text-ink-faint">Paid</dt><dd class="font-medium text-emerald-600 dark:text-emerald-400">$65.00</dd></div>
          </dl>
          <div class="mt-5 flex items-center gap-2 rounded-lg bg-iris-wash px-3 py-2.5 text-sm text-iris-deep dark:bg-iris/10 dark:text-iris-soft">
            <span class="grid h-6 w-6 place-items-center rounded-full bg-iris text-white animate-pulse-ring">
              <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            Reminder sent • .ics added to calendar
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ══════════════════ LOGOS / CATEGORY STRIP ══════════════════ --}}
<section class="border-y border-ink/10 bg-paper-sunk py-6 dark:border-paper/10 dark:bg-night-raised">
  <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-8 gap-y-3 px-5 text-sm font-medium text-ink-faint">
    <span class="text-xs uppercase tracking-widest">Built for</span>
    @foreach ($categories as $cat)
      <a href="{{ route('marketplace', ['category' => $cat->slug]) }}" class="transition hover:text-ink dark:hover:text-paper">{{ $cat->name }}</a>
    @endforeach
  </div>
</section>

{{-- ══════════════════ BENTO FEATURES ══════════════════ --}}
<section id="features" class="mx-auto max-w-7xl px-5 py-20">
  <div class="max-w-2xl" data-aos="fade-up">
    <span class="font-mono text-xs font-semibold uppercase tracking-widest text-iris">The toolkit</span>
    <h2 class="mt-3 font-display text-4xl font-semibold text-ink sm:text-5xl dark:text-paper">Everything a booking needs, nothing it doesn't.</h2>
  </div>

  <div class="mt-12 grid auto-rows-[minmax(0,1fr)] gap-4 md:grid-cols-3 lg:grid-cols-4">
    {{-- Big feature: availability engine --}}
    <div class="group relative overflow-hidden rounded-xl2 border border-ink/10 bg-ink p-7 text-paper md:col-span-2 md:row-span-2 dark:border-paper/10" data-aos="fade-up">
      <span class="font-mono text-xs uppercase tracking-widest text-iris-soft">Availability engine</span>
      <h3 class="mt-3 font-display text-2xl font-semibold">Never double-booked. Ever.</h3>
      <p class="mt-2 max-w-sm text-sm leading-relaxed text-paper/70">Real-time slot generation across staff hours, buffers, holidays and resources — with row-level locking so two people can't grab the same slot.</p>
      <div class="mt-6 grid grid-cols-4 gap-2">
        @foreach (['9:00','9:30','10:00','10:30','11:00','11:30','1:00','1:30'] as $i => $t)
          <span class="rounded-lg border border-paper/15 px-2 py-2 text-center font-mono text-xs {{ in_array($i,[2,5]) ? 'bg-paper/10 text-paper/40 line-through' : 'bg-iris text-white' }}">{{ $t }}</span>
        @endforeach
      </div>
    </div>

    @php
      $cells = [
        ['Deposits & payments', 'Stripe, PayPal, Razorpay or manual — take a deposit or full payment at booking. PDF invoices included.'],
        ['Automatic reminders', 'Queued email + SMS reminders before every appointment. No-shows drop, revenue climbs.'],
        ['Real-time chat', 'Customers message your front desk live, with typing indicators and read receipts.'],
        ['Reviews that count', 'Only real, completed bookings can leave a review. Ratings you can actually trust.'],
        ['Your own page', 'A polished booking page at /your-name — no code, live in minutes.'],
        ['Multi-staff & resources', 'Rooms, chairs, equipment — book people and things without collisions.'],
      ];
    @endphp
    @foreach ($cells as $i => [$title, $body])
      <div class="rounded-xl2 border border-ink/10 bg-paper-raised p-6 transition hover:-translate-y-1 hover:shadow-lift dark:border-paper/10 dark:bg-night-raised" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 60 }}">
        <div class="mb-3 grid h-9 w-9 place-items-center rounded-lg bg-iris-wash text-iris dark:bg-iris/15">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">{{ $title }}</h3>
        <p class="mt-1.5 text-sm leading-relaxed text-ink-faint">{{ $body }}</p>
      </div>
    @endforeach
  </div>
</section>

{{-- ══════════════════ HOW IT WORKS ══════════════════ --}}
<section id="how" class="border-y border-ink/10 bg-paper-sunk py-20 dark:border-paper/10 dark:bg-night-raised">
  <div class="mx-auto max-w-7xl px-5">
    <div class="max-w-2xl" data-aos="fade-up">
      <span class="font-mono text-xs font-semibold uppercase tracking-widest text-iris">Live in an afternoon</span>
      <h2 class="mt-3 font-display text-4xl font-semibold text-ink sm:text-5xl dark:text-paper">From sign-up to first booking in three steps.</h2>
    </div>
    <div class="mt-12 grid gap-6 md:grid-cols-3">
      @php
        $steps = [
          ['Set up your page', 'Add services, staff and working hours in a guided wizard. Pick your brand colour and you\'re live.'],
          ['Share your link', 'Drop your BookingHub link in your bio, on your door, anywhere. Clients book themselves in seconds.'],
          ['Get paid & show up', 'Deposits land, reminders go out, and your calendar fills. You just do the work you love.'],
        ];
      @endphp
      @foreach ($steps as $i => [$title, $body])
        <div class="relative" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
          <span class="font-display text-6xl font-semibold text-iris/20">0{{ $i + 1 }}</span>
          <h3 class="mt-2 font-display text-xl font-semibold text-ink dark:text-paper">{{ $title }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-ink-faint">{{ $body }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════════════ FEATURED BUSINESSES ══════════════════ --}}
@if ($featured->isNotEmpty())
<section class="mx-auto max-w-7xl px-5 py-20">
  <div class="flex items-end justify-between gap-4" data-aos="fade-up">
    <div>
      <span class="font-mono text-xs font-semibold uppercase tracking-widest text-iris">On the marketplace</span>
      <h2 class="mt-3 font-display text-4xl font-semibold text-ink dark:text-paper">Book with real businesses today.</h2>
    </div>
    <a href="{{ route('marketplace') }}" class="hidden shrink-0 text-sm font-semibold text-iris hover:underline sm:block">View all &rarr;</a>
  </div>
  <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($featured as $biz)
      <a href="{{ route('business.page', $biz) }}" class="group overflow-hidden rounded-xl2 border border-ink/10 bg-paper-raised transition hover:-translate-y-1 hover:shadow-lift dark:border-paper/10 dark:bg-night-raised" data-aos="fade-up">
        <div class="h-32 bg-gradient-to-br from-iris/80 to-iris-deep" style="background:linear-gradient(135deg, {{ $biz->brandColor() }}, {{ $biz->brandColor() }}cc)"></div>
        <div class="p-5">
          <div class="flex items-center gap-2">
            <h3 class="font-display text-lg font-semibold text-ink dark:text-paper">{{ $biz->name }}</h3>
          </div>
          <p class="mt-1 text-sm text-ink-faint">{{ $biz->category?->name }} @if($biz->city) · {{ $biz->city }} @endif</p>
          <div class="mt-3 flex items-center justify-between">
            <x-stars :rating="$biz->averageRating()" :count="$biz->reviews_count" />
            <span class="text-sm font-semibold text-iris group-hover:underline">Book &rarr;</span>
          </div>
        </div>
      </a>
    @endforeach
  </div>
</section>
@endif

{{-- ══════════════════ TESTIMONIAL ══════════════════ --}}
<section class="mx-auto max-w-5xl px-5 py-16">
  <figure class="rounded-xl2 border-2 border-ink bg-paper-raised p-8 text-center shadow-lift md:p-12 dark:border-paper/20 dark:bg-night-raised" data-aos="zoom-in">
    <blockquote class="font-display text-2xl font-medium leading-snug text-ink sm:text-3xl dark:text-paper">
      "We cut no-shows by 60% in the first month. The reminders alone paid for the whole thing."
    </blockquote>
    <figcaption class="mt-6 flex items-center justify-center gap-3">
      <img src="{{ route('avatar.initials', ['name' => 'Amara Okafor']) }}" class="h-10 w-10 rounded-full" alt="">
      <div class="text-left">
        <p class="text-sm font-semibold text-ink dark:text-paper">Amara Okafor</p>
        <p class="text-xs text-ink-faint">Owner, Velvet & Co. Hair Studio</p>
      </div>
    </figcaption>
  </figure>
</section>

{{-- ══════════════════ FAQ ══════════════════ --}}
<section class="mx-auto max-w-3xl px-5 py-16">
  <h2 class="text-center font-display text-4xl font-semibold text-ink dark:text-paper" data-aos="fade-up">Questions, answered.</h2>
  <div class="mt-10 space-y-3" x-data="{ open: 0 }">
    @php
      $faqs = [
        ['Do my clients need an account to book?', 'No. Guests can book with just a name and email. Accounts are optional and let clients manage their bookings and chat with you.'],
        ['How do payments work?', 'Connect Stripe, PayPal or Razorpay — or take manual/cash. You can require a deposit or full payment at booking, and every paid booking gets a PDF invoice.'],
        ['Can I use my own branding?', 'Yes. Set your brand colour, logo and cover on your public page. Paid plans remove BookingHub branding entirely.'],
        ['Is it really self-hosted?', 'Yes — you run it on your own server with Laravel, MySQL and a queue worker. The README walks through every command.'],
      ];
    @endphp
    @foreach ($faqs as $i => [$q, $a])
      <div class="overflow-hidden rounded-xl border border-ink/10 bg-paper-raised dark:border-paper/10 dark:bg-night-raised" data-aos="fade-up">
        <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
          <span class="font-display text-base font-semibold text-ink dark:text-paper">{{ $q }}</span>
          <svg :class="open === {{ $i }} ? 'rotate-45' : ''" class="h-5 w-5 shrink-0 text-iris transition" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        </button>
        <div x-show="open === {{ $i }}" x-collapse x-cloak><p class="px-5 pb-5 text-sm leading-relaxed text-ink-faint">{{ $a }}</p></div>
      </div>
    @endforeach
  </div>
</section>

{{-- ══════════════════ CTA ══════════════════ --}}
<section class="mx-auto max-w-7xl px-5 pb-8">
  <div class="relative overflow-hidden rounded-[2rem] bg-ink px-6 py-16 text-center text-paper md:py-20 dark:bg-night-raised" data-aos="zoom-in">
    <div class="grain absolute inset-0 opacity-40"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold sm:text-5xl">Your calendar is about to get a lot calmer.</h2>
      <p class="mx-auto mt-4 max-w-md text-paper/70">Start free. Take your first booking today.</p>
      <div class="mt-8 flex flex-wrap justify-center gap-3">
        <x-button href="{{ route('register') }}?intent=business" variant="accent" size="lg">Create your booking page</x-button>
        <x-button href="{{ route('pricing') }}" variant="outline" size="lg" class="!border-paper/25 !text-paper hover:!bg-paper/10">See pricing</x-button>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  window.addEventListener('load', () => {
    if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    tl.from('.hero-line', { yPercent: 110, opacity: 0, duration: 0.8, stagger: 0.08 })
      .from('.hero-fade', { y: 16, opacity: 0, duration: 0.6, stagger: 0.12 }, '-=0.4')
      .from('.hero-ticket', { y: 30, opacity: 0, scale: 0.96, duration: 0.9 }, '-=0.7');

    document.querySelectorAll('[data-count]').forEach(el => {
      const target = +el.dataset.count;
      gsap.to({ v: 0 }, { v: target, duration: 1.6, ease: 'power2.out', scrollTrigger: false,
        onUpdate() { el.textContent = Math.floor(this.targets()[0].v).toLocaleString(); } });
    });
  });
</script>
@endpush
